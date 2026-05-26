<?php

namespace App\Services;

use App\Models\OrderReceipt;
use App\Exceptions\TooManyOperationsException;
use App\Services\LogActivityService;
use App\Services\Onboarding\OnboardingService;
use App\Services\RateLimiterService;
use App\Services\SendReceiptViaWhatsAppService;
use App\Services\SendReceiptViaEmailService;
use App\Services\Subscriptions\SubscriptionGuard;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class DeliverOrderReceiptService
{
    /**
     * Orquesta la entrega de la boleta al cliente.
     * 
     * Flujo:
     * 1. Intenta WhatsApp (prioridad en Perú)
     * 2. Si falla WhatsApp → Intenta Email (fallback)
     * 3. Si ambos fallan → log + auditoría
     * 
     * Retorna array con estados de entrega.
     */
    public static function deliver(OrderReceipt $receipt): array
    {
        $store = $receipt->store;
        
        // Verificar que la suscripción permita enviar comprobantes
        SubscriptionGuard::ensureCanSendComprobantes($store);
        
        // Rate limiting ya aplicado en los servicios individuales (WhatsApp/Email)
        // No duplicamos aquí para evitar doble conteo
        
        $results = [
            'whatsapp_sent' => false,
            'whatsapp_failed' => false,
            'whatsapp_error' => null,
            'email_sent' => false,
            'email_failed' => false,
            'email_error' => null,
        ];

        // 1️⃣ Intento WhatsApp (prioridad)
        try {
            SendReceiptViaWhatsAppService::send($receipt);
            $results['whatsapp_sent'] = true;

            // Auditoría
            LogActivityService::log(
                store: $receipt->store,
                action: 'receipt_sent_whatsapp',
                subject: $receipt,
                user: null,
                metadata: ['phone' => $receipt->customer_snapshot['phone'] ?? null]
            );

            // Marcar onboarding: primera boleta enviada (WhatsApp)
            $previousSent = OrderReceipt::where('store_id', $store->id)
                ->where('id', '!=', $receipt->id)
                ->whereNotNull('delivery_metadata')
                ->exists();
            
            if (!$previousSent) {
                OnboardingService::markCompleted($store, 'send_receipt');
            }

            // Si WhatsApp funciona, no intentamos Email
            return $results;
        } catch (\Exception $e) {
            $results['whatsapp_failed'] = true;
            $results['whatsapp_error'] = $e->getMessage();

            Log::warning('WhatsApp falló, intentando Email como fallback', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);

            // Auditoría de fallo WhatsApp
            LogActivityService::log(
                store: $receipt->store,
                action: 'receipt_delivery_whatsapp_failed',
                subject: $receipt,
                user: null,
                metadata: ['error' => $e->getMessage()]
            );
        }

        // 2️⃣ Fallback: Email
        try {
            SendReceiptViaEmailService::send($receipt);
            $results['email_sent'] = true;

            // Marcar onboarding: primera boleta enviada (Email como fallback)
            $previousSent = OrderReceipt::where('store_id', $store->id)
                ->where('id', '!=', $receipt->id)
                ->whereNotNull('delivery_metadata')
                ->exists();
            
            if (!$previousSent) {
                OnboardingService::markCompleted($store, 'send_receipt');
            }

            // Auditoría
            LogActivityService::log(
                store: $receipt->store,
                action: 'receipt_sent_email',
                subject: $receipt,
                user: null,
                metadata: ['email' => $receipt->customer_snapshot['email'] ?? null]
            );
        } catch (\Exception $e) {
            $results['email_failed'] = true;
            $results['email_error'] = $e->getMessage();

            Log::error('Email también falló', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);

            // Auditoría de fallo Email
            LogActivityService::log(
                store: $receipt->store,
                action: 'receipt_delivery_email_failed',
                subject: $receipt,
                user: null,
                metadata: ['error' => $e->getMessage()]
            );
        }

        // 3️⃣ Si ambos fallaron
        if ($results['whatsapp_failed'] && $results['email_failed']) {
            LogActivityService::log(
                store: $receipt->store,
                action: 'receipt_delivery_failed',
                subject: $receipt,
                user: null,
                metadata: [
                    'whatsapp_error' => $results['whatsapp_error'],
                    'email_error' => $results['email_error'],
                ]
            );
        }

        // Guardar resultados en metadata del receipt (opcional, para tracking)
        DB::transaction(function () use ($receipt, $results) {
            $receipt->update([
                'delivery_metadata' => array_merge(
                    $receipt->delivery_metadata ?? [],
                    [
                        'last_delivery_attempt_at' => now()->toIso8601String(),
                        'last_delivery_results' => $results,
                    ]
                ),
            ]);
        });

        return $results;
    }
}

