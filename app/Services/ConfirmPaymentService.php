<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Payment;
use App\Services\Onboarding\OnboardingService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ConfirmPaymentService
{
    /**
     * Create a new class instance.
     */
    public static function confirm(
        Payment $payment,
        ?string $reference = null,
        array $metadata = []
    ): Payment {
        // Idempotencia: si ya está pagado, devolver tal cual
        if ($payment->status === PaymentStatus::PAID) {
            return $payment;
        }

        if ($payment->status !== PaymentStatus::PENDING) {
            throw new RuntimeException('El pago no puede confirmarse en su estado actual.');
        }

        return DB::transaction(function () use ($payment, $reference, $metadata) {
            $payment->update([
                'status' => PaymentStatus::PAID,
                'reference' => $reference ?? $payment->reference,
                'metadata' => array_merge($payment->metadata ?? [], $metadata),
                'paid_at' => now(),
            ]);

            // Solo actualizar order si existe (pagos de facturas no tienen order_id)
            $order = $payment->order;

            if ($order) {
                $store = $order->store;
                $order->update([
                    'payment_status' => PaymentStatus::PAID,
                    'status' => OrderStatus::PAID,
                ]);

                // Marcar onboarding: primer pago aprobado (solo si es pago de orden)
                $paidPaymentsCount = Payment::whereHas('order', function ($q) use ($store) {
                    $q->where('store_id', $store->id);
                })
                    ->where('status', PaymentStatus::PAID)
                    ->whereNotNull('order_id')
                    ->count();
                if ($paidPaymentsCount === 1) {
                    OnboardingService::markCompleted($store, 'approve_payment');
                }
            }

            return $payment->fresh(['order', 'subscriptionInvoice']);
        });
    }
}
