<?php

namespace App\Jobs;

use App\Models\Store;
use App\Services\Notifications\NotificationRuleService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job para evaluar y enviar notificaciones proactivas.
 * 
 * Se ejecuta cada hora y evalúa reglas de notificación para todas las tiendas activas.
 * Garantiza idempotencia (una notificación por tipo por día).
 */
class EvaluateNotifications implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $stores = Store::where('is_active', true)
            ->with(['subscription', 'users' => function ($q) {
                $q->where('role', 'owner');
            }])
            ->get();

        $notificationsSent = 0;

        foreach ($stores as $store) {
            try {
                $notifications = NotificationRuleService::evaluate($store);

                foreach ($notifications as $notification) {
                    // Enviar notificación según canal
                    $sent = self::sendNotification($notification);

                    if ($sent) {
                        // Marcar como enviada (idempotencia)
                        NotificationRuleService::markAsSent(
                            $store,
                            $notification['type'],
                            $notification['channel'],
                            $notification['metadata']
                        );
                        $notificationsSent++;
                    }
                }
            } catch (\Exception $e) {
                Log::error("Error al evaluar notificaciones para tienda {$store->id}: " . $e->getMessage());
            }
        }

        if ($notificationsSent > 0) {
            Log::info("Job EvaluateNotifications completado: {$notificationsSent} notificaciones enviadas");
        }
    }

    /**
     * Envía una notificación según el canal especificado.
     * 
     * @param array $notification Datos de la notificación
     * @return bool True si se envió exitosamente
     */
    protected static function sendNotification(array $notification): bool
    {
        $store = $notification['store'];
        $type = $notification['type'];
        $channel = $notification['channel'];
        $metadata = $notification['metadata'];

        // Obtener owner de la tienda
        $owner = $store->users()->where('role', 'owner')->first();
        if (!$owner) {
            Log::warning("Tienda {$store->id} no tiene owner para notificaciones");
            return false;
        }

        try {
            // Usar notificaciones de Laravel según el tipo
            if ($channel === 'email' || $channel === 'whatsapp') {
                // Mapear tipos de notificación a clases de notificación
                $notification = self::createNotification($type, $store, $metadata);
                
                if ($notification) {
                    $owner->notify($notification);
                    return true;
                }
            }

            return false;
        } catch (\Exception $e) {
            Log::error("Error al enviar notificación {$type} a tienda {$store->id}: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Crea una instancia de notificación según el tipo.
     */
    protected static function createNotification(string $type, Store $store, array $metadata)
    {
        switch ($type) {
            case 'invoice_due':
                $invoice = \App\Models\SubscriptionInvoice::find($metadata['invoice_id'] ?? null);
                if ($invoice) {
                    return new \App\Notifications\InvoiceDueSoon(
                        $invoice,
                        $metadata['days_until_due'] ?? 0
                    );
                }
                break;

            case 'subscription_suspended':
                $subscription = $store->subscription;
                if ($subscription) {
                    return new \App\Notifications\SubscriptionSuspended($subscription);
                }
                break;

            case 'plan_limit_warning':
                // Por ahora solo log, no hay notificación específica
                break;

            case 'sunat_pending':
                // Por ahora solo log, no hay notificación específica
                break;

            case 'subscription_past_due':
                // Por ahora solo log, no hay notificación específica
                break;
        }

        return null;
    }
}
