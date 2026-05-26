<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderReceipt;
use App\Models\Payment;
use App\Events\ReceiptCreated;
use App\Exceptions\PlanLimitExceededException;
use App\Services\LogActivityService;
use App\Services\Onboarding\OnboardingService;
use App\Services\Operations\BusinessMetricsService;
use App\Services\PlanLimitsService;
use App\Services\Subscriptions\SubscriptionGuard;
use Illuminate\Support\Facades\DB;
use RuntimeException;
use Carbon\Carbon;

class CreateOrderReceiptService
{
    public static function create(Order $order, Payment $payment): OrderReceipt
    {
        if ($order->status->value !== 'paid') {
            throw new RuntimeException('La orden no está pagada.');
        }

        if ($payment->status->value !== 'paid') {
            throw new RuntimeException('El pago no está aprobado.');
        }

        if ($payment->order_id !== $order->id) {
            throw new RuntimeException('El pago no pertenece a la orden.');
        }

        $store = $order->store;

        // Verificar que la suscripción permita crear boletas (past_due o suspended bloquean)
        SubscriptionGuard::ensureCanIssueReceipts($store);

        // Verificar límite de plan (boletas por mes) ANTES de crear
        $usedThisMonth = OrderReceipt::query()
            ->where('store_id', $store->id)
            ->whereMonth('issued_at', Carbon::now()->month)
            ->whereYear('issued_at', Carbon::now()->year)
            ->count();

        try {
            PlanLimitsService::ensureWithinLimit(
                store: $store,
                metric: 'receipts_per_month',
                currentCount: $usedThisMonth,
                amountToAdd: 1
            );
        } catch (PlanLimitExceededException $e) {
            // Auditoría cuando se excede límite
            $subscription = $store->subscription;
            $metadata = $subscription?->metadata ?? [];
            $limitsSnapshot = $subscription?->limits_snapshot ?? [];
            $planSnapshot = $metadata['plan_snapshot'] 
                ?? $limitsSnapshot['plan_snapshot'] 
                ?? $limitsSnapshot;
            
            LogActivityService::log(
                store: $store,
                action: 'plan_limit_exceeded',
                subject: $order,
                user: null,
                metadata: [
                    'metric' => 'receipts_per_month',
                    'limit' => $planSnapshot['max_receipts_per_month'] ?? null,
                    'used' => $usedThisMonth,
                ]
            );
            
            throw $e;
        }

        return DB::transaction(function () use ($order, $payment) {
            $existing = OrderReceipt::where('order_id', $order->id)->first();

            if ($existing) {
                return $existing;
            }

            $nextNumber = OrderReceipt::where('store_id', $order->store_id)
                ->lockForUpdate()
                ->max('number');

            $receiptNumber = $nextNumber ? $nextNumber + 1 : 1;

            $receipt = OrderReceipt::create([
                'store_id' => $order->store_id,
                'order_id' => $order->id,
                'payment_id' => $payment->id,
                'number' => $receiptNumber,
                'type' => 'boleta',
                'currency' => $order->currency,
                'subtotal' => $order->subtotal,
                'tax' => $order->tax,
                'total' => $order->total,
                'customer_snapshot' => [
                    'name' => $order->customer_name,
                    'email' => $order->customer_email,
                    'phone' => $order->customer_phone,
                    'document' => $order->document_number,
                ],
                'items_snapshot' => $order->items->map(fn ($item) => [
                    'product_name' => $item->product_name,
                    'sku' => $item->product_sku,
                    'price' => $item->price,
                    'quantity' => $item->quantity,
                    'subtotal' => $item->subtotal,
                    'total' => $item->total,
                ])->toArray(),
                'issued_at' => Carbon::now(),
            ]);

            // Disparar evento para SUNAT (desacoplado)
            event(new ReceiptCreated($receipt));

            // Marcar onboarding: primera boleta emitida
            $receiptsCount = OrderReceipt::where('store_id', $order->store_id)->count();
            if ($receiptsCount === 1) {
                OnboardingService::markCompleted($order->store, 'issue_receipt');
            }

            // Enviar notificación de boleta emitida
            \App\Services\Notifications\SendNotificationService::sendReceiptIssued($order->store, $receipt);

            // Invalidar cache de métricas de negocio (el mes actual)
            BusinessMetricsService::clearCache($order->store, Carbon::now());

            return $receipt;
        });
    }
}

