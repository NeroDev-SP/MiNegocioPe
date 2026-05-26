<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class RefundService
{
    /**
     * Create a new class instance.
     */
    public static function refund(
        Payment $payment,
        string $reason = 'refund_requested',
        array $metadata = []
    ): Payment {
        if ($payment->status === PaymentStatus::REFUNDED) {
            return $payment;
        }

        if ($payment->status !== PaymentStatus::PAID) {
            throw new RuntimeException('Solo se pueden reembolsar pagos confirmados.');
        }

        $order = $payment->order;

        if (! $order || $order->status !== OrderStatus::PAID) {
            throw new RuntimeException('La orden no está en estado pagado.');
        }

        return DB::transaction(function () use ($payment, $order, $reason, $metadata) {
            $payment->update([
                'status' => PaymentStatus::REFUNDED,
                'metadata' => array_merge(
                    $payment->metadata ?? [],
                    [
                        'refund_reason' => $reason,
                        'refunded_at' => now(),
                    ],
                    $metadata
                ),
            ]);

            $order->update([
                'status' => OrderStatus::REFUNDED,
            ]);

            return $payment;
        });
    }
}
