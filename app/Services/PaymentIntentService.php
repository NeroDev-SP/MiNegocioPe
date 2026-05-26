<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use App\Models\PaymentMethod;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class PaymentIntentService
{
    /**
     * Create a new class instance.
     */
    public static function create(
        Order $order,
        PaymentMethod $paymentMethod,
        string $provider,
        array $metadata = []
    ): Payment {
        self::assertOrderPayable($order);

        return DB::transaction(function () use ($order, $paymentMethod, $provider, $metadata) {
            $existing = $order->payment()
                ->where('status', PaymentStatus::PENDING)
                ->first();

            if ($existing) {
                return $existing;
            }

            return Payment::create([
                'order_id' => $order->id,
                'payment_method_id' => $paymentMethod->id,
                'amount' => $order->total,
                'currency' => $order->currency,
                'provider' => $provider,
                'status' => PaymentStatus::PENDING,
                'metadata' => $metadata,
            ]);
        });
    }

    protected static function assertOrderPayable(Order $order): void
    {
        if ($order->status !== OrderStatus::PENDING) {
            throw new RuntimeException('La orden no está disponible para pago.');
        }

        if ($order->payment_status === PaymentStatus::PAID) {
            throw new RuntimeException('La orden ya fue pagada.');
        }

        if ($order->total <= 0) {
            throw new RuntimeException('La orden no tiene un monto válido.');
        }
    }
}
