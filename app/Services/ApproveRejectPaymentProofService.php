<?php

namespace App\Services;

use App\Events\PaymentApproved;
use App\Events\PaymentRejected;
use App\Models\PaymentProof;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class ApproveRejectPaymentProofService
{
    public static function approve(PaymentProof $proof): void
    {
        if ($proof->status !== 'pending') {
            throw new RuntimeException('El comprobante no está pendiente.');
        }

        $payment = $proof->payment;

        if ($payment->status !== 'pending') {
            throw new RuntimeException('El pago no está pendiente.');
        }

        DB::transaction(function () use ($proof, $payment) {
            $proof->update([
                'status' => 'approved',
            ]);

            ConfirmPaymentService::confirm($payment);

            event(new PaymentApproved($payment));

            LogActivityService::log(
                store: $proof->payment->order->store,
                action: 'payment_proof_approved',
                subject: $proof,
                user: auth()->user()
            );
        });
    }

    public static function reject(PaymentProof $proof, string $reason = 'invalid_proof'): void
    {
        if ($proof->status !== 'pending') {
            throw new RuntimeException('El comprobante no está pendiente.');
        }

        $payment = $proof->payment;

        if ($payment->status !== 'pending') {
            throw new RuntimeException('El pago no está pendiente.');
        }

        DB::transaction(function () use ($proof, $payment, $reason) {
            $proof->update([
                'status' => 'rejected',
                'metadata' => array_merge(
                    $proof->metadata ?? [],
                    ['reject_reason' => $reason]
                ),
            ]);

            CancelPaymentService::cancel(
                $payment,
                'proof_rejected',
                ['proof_id' => $proof->id]
            );

            event(new PaymentRejected($payment));

            LogActivityService::log(
                store: $proof->payment->order->store,
                action: 'payment_proof_rejected',
                subject: $proof,
                user: auth()->user(),
                metadata: ['reject_reason' => $reason]
            );
        });
    }
}
