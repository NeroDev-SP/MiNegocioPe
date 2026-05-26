<?php

namespace App\Services;

use App\Enums\PaymentStatus;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CancelPaymentService
{
    /**
     * Create a new class instance.
     */
    public static function cancel(
        Payment $payment,
        string $reason = 'failed',
        array $metadata = []
    ): Payment {
        if (in_array($payment->status, [PaymentStatus::FAILED, PaymentStatus::REFUNDED], true)) {
            return $payment;
        }

        if ($payment->status !== PaymentStatus::PENDING) {
            throw new RuntimeException('El pago no puede cancelarse en su estado actual.');
        }

        return DB::transaction(function () use ($payment, $reason, $metadata) {
            $payment->update([
                'status' => PaymentStatus::FAILED,
                'metadata' => array_merge(
                    $payment->metadata ?? [],
                    ['cancel_reason' => $reason],
                    $metadata
                ),
            ]);

            // No tocamos la orden: permite reintentos de pago.
            return $payment;
        });
    }
}
