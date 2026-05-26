<?php

namespace App\Services\Billing;

use App\Models\Subscription;
use App\Models\SubscriptionInvoice;
use App\Services\LogActivityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Create Subscription Invoice Service
 * 
 * Crea una factura de suscripción para un período.
 * 
 * Reglas:
 * - Lee el precio desde subscription.metadata.plan_snapshot.price_monthly
 * - Idempotente (una factura por período)
 * - No cobra automáticamente
 */
class CreateSubscriptionInvoiceService
{
    /**
     * Crea una factura de suscripción para el período actual.
     * 
     * Idempotente: si ya existe una factura para el período, la retorna.
     * 
     * @param Subscription $subscription Suscripción
     * @return SubscriptionInvoice Factura creada o existente
     */
    public static function create(Subscription $subscription): SubscriptionInvoice
    {
        return DB::transaction(function () use ($subscription) {
            $store = $subscription->store;
            $planSnapshot = $subscription->metadata['plan_snapshot'] ?? [];

            // Obtener precio desde snapshot (fuente de verdad)
            $price = $planSnapshot['price_monthly'] ?? $subscription->price_snapshot ?? 0;
            $currency = $planSnapshot['currency'] ?? $subscription->currency ?? 'PEN';

            // Crear o obtener factura existente (idempotencia)
            $invoice = SubscriptionInvoice::firstOrCreate(
                [
                    'subscription_id' => $subscription->id,
                    'period_start' => $subscription->starts_at->toDateString(),
                    'period_end' => $subscription->ends_at->toDateString(),
                ],
                [
                    'store_id' => $store->id,
                    'amount' => $price,
                    'currency' => $currency,
                    'status' => 'pending',
                    'due_at' => now()->addDays(5), // 5 días para pagar
                    'metadata' => [
                        'plan_code' => $planSnapshot['code'] ?? null,
                        'plan_name' => $planSnapshot['name'] ?? null,
                    ],
                ]
            );

            // Solo auditar si es nueva
            if ($invoice->wasRecentlyCreated) {
                LogActivityService::log(
                    store: $store,
                    action: 'subscription_invoice_created',
                    subject: $invoice,
                    user: null,
                    metadata: [
                        'amount' => $price,
                        'currency' => $currency,
                        'period_start' => $subscription->starts_at->toDateString(),
                        'period_end' => $subscription->ends_at->toDateString(),
                    ]
                );

                // Enviar notificación inmediata
                \App\Services\Notifications\SendNotificationService::sendInvoiceCreated($store, $invoice);
            }

            return $invoice;
        });
    }
}

