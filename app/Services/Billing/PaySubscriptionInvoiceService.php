<?php

namespace App\Services\Billing;

use App\Enums\SubscriptionStatus;
use App\Models\Payment;
use App\Models\SubscriptionInvoice;
use App\Services\ConfirmPaymentService;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Pay Subscription Invoice Service
 * 
 * Marca una factura de suscripción como pagada.
 * 
 * Flujo:
 * 1. Crea Payment (sin order_id, solo subscription_invoice_id)
 * 2. Usa ConfirmPaymentService para confirmar el pago
 * 3. Marca invoice como paid
 * 
 * Reglas:
 * - NO crea boleta
 * - NO toca SUNAT
 * - NO toca órdenes del negocio
 * - Solo marca invoice como pagada
 */
class PaySubscriptionInvoiceService
{
    /**
     * Marca una factura como pagada.
     * 
     * Crea un Payment y lo confirma, luego marca la invoice como paid.
     * 
     * @param SubscriptionInvoice $invoice Factura a pagar
     * @param string|null $reference Referencia del pago (opcional)
     * @param string $method Método de pago (yape, plin, transfer, etc.)
     * @return SubscriptionInvoice Factura marcada como pagada
     */
    public static function pay(
        SubscriptionInvoice $invoice,
        ?string $proofPath = null,
        string $method = 'manual'
    ): SubscriptionInvoice {
        if ($invoice->status === 'paid') {
            throw new RuntimeException('La factura ya está pagada.');
        }

        if ($invoice->status !== 'pending') {
            throw new RuntimeException('La factura no puede pagarse en su estado actual.');
        }

        return DB::transaction(function () use ($invoice, $proofPath, $method) {
            $store = $invoice->store;

            // Crear Payment (sin order_id, solo subscription_invoice_id)
            // Payment no tiene store_id directo, pero subscription_invoice lo tiene
            $payment = Payment::create([
                'order_id' => null, // No es pago de orden
                'subscription_invoice_id' => $invoice->id,
                'amount' => $invoice->amount,
                'currency' => $invoice->currency,
                'method' => $method,
                'status' => 'pending',
                'reference' => $proofPath, // Guardamos la ruta del comprobante como referencia
                'metadata' => $proofPath ? ['proof_path' => $proofPath] : null,
            ]);

            // Confirmar el pago (NO afecta órdenes porque no tiene order_id)
            ConfirmPaymentService::confirm($payment, $proofPath);

            // Marcar invoice como pagada
            $invoice->update([
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            // Auditoría
            LogActivityService::log(
                store: $store,
                action: 'subscription_invoice_paid',
                subject: $invoice,
                user: null,
                metadata: [
                    'amount' => $invoice->amount,
                    'method' => $method,
                    'proof_path' => $proofPath,
                    'payment_id' => $payment->id,
                ]
            );

            // Reactivación automática si la suscripción estaba en past_due o suspended
            $subscription = $invoice->subscription;
            if ($subscription && $subscription->status !== SubscriptionStatus::ACTIVE) {
                $oldStatus = $subscription->status->value;
                $subscription->update(['status' => SubscriptionStatus::ACTIVE]);

                LogActivityService::log(
                    store: $store,
                    action: 'subscription_reactivated',
                    subject: $subscription,
                    user: null,
                    metadata: [
                        'previous_status' => $oldStatus,
                        'reason' => 'invoice_paid',
                        'invoice_id' => $invoice->id,
                    ]
                );
            }

            return $invoice->fresh();
        });
    }
}

