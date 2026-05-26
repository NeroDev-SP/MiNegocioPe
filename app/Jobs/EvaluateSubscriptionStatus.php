<?php

namespace App\Jobs;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use App\Services\LogActivityService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job para evaluar y actualizar el estado de suscripciones basado en facturas pendientes.
 * 
 * Se ejecuta cada hora y evalúa suscripciones activas para determinar si deben
 * entrar en past_due (soft lock) o suspended (hard lock) por falta de pago.
 * 
 * Lógica:
 * - Si hay invoice pending y due_at < now() pero dentro de grace period → past_due
 * - Si hay invoice pending y due_at + grace_days < now() → suspended
 * - Idempotente (no spam de logs)
 */
class EvaluateSubscriptionStatus implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $graceDays = config('subscriptions.grace_days', 7);
        $now = now();

        // Buscar suscripciones que necesitan evaluación (activas, past_due o suspended)
        $subscriptions = Subscription::whereIn('status', [
            SubscriptionStatus::ACTIVE,
            SubscriptionStatus::PAST_DUE,
            SubscriptionStatus::SUSPENDED,
        ])
            ->where('is_active', true)
            ->with(['invoices' => function ($query) {
                $query->where('status', 'pending')
                    ->orderBy('due_at', 'desc');
            }])
            ->get();

        $pastDueSet = 0;
        $suspendedSet = 0;
        $reactivated = 0;

        foreach ($subscriptions as $subscription) {
            // Obtener la última factura pendiente
            $unpaidInvoice = $subscription->invoices
                ->where('status', 'pending')
                ->sortByDesc('due_at')
                ->first();

            // Si no hay factura pendiente y está en past_due o suspended, reactivar
            if (!$unpaidInvoice) {
                if ($subscription->status !== SubscriptionStatus::ACTIVE) {
                    $subscription->update(['status' => SubscriptionStatus::ACTIVE]);
                    $reactivated++;

                    LogActivityService::log(
                        store: $subscription->store,
                        action: 'subscription_reactivated',
                        subject: $subscription,
                        user: null,
                        metadata: ['reason' => 'no_unpaid_invoices']
                    );
                }
                continue;
            }

            // Si la factura aún no vence, no hacer nada
            if ($now->lt($unpaidInvoice->due_at)) {
                // Si está en past_due o suspended pero la factura no vence, reactivar
                if ($subscription->status !== SubscriptionStatus::ACTIVE) {
                    $subscription->update(['status' => SubscriptionStatus::ACTIVE]);
                    $reactivated++;

                    LogActivityService::log(
                        store: $subscription->store,
                        action: 'subscription_reactivated',
                        subject: $subscription,
                        user: null,
                        metadata: ['reason' => 'invoice_not_due_yet']
                    );
                }
                continue;
            }

            $graceEndsAt = $unpaidInvoice->due_at->copy()->addDays($graceDays);

            // Determinar nuevo estado
            if ($now->lte($graceEndsAt)) {
                // Dentro del grace period → past_due (soft lock)
                if ($subscription->status !== SubscriptionStatus::PAST_DUE) {
                    $subscription->update(['status' => SubscriptionStatus::PAST_DUE]);
                    $pastDueSet++;

                    // Auditoría (solo si cambió de estado)
                    LogActivityService::log(
                        store: $subscription->store,
                        action: 'subscription_past_due',
                        subject: $subscription,
                        user: null,
                        metadata: [
                            'invoice_id' => $unpaidInvoice->id,
                            'due_at' => $unpaidInvoice->due_at->toIso8601String(),
                            'grace_ends_at' => $graceEndsAt->toIso8601String(),
                        ]
                    );
                }
            } else {
                // Después del grace period → suspended (hard lock)
                if ($subscription->status !== SubscriptionStatus::SUSPENDED) {
                    $subscription->update(['status' => SubscriptionStatus::SUSPENDED]);
                    $suspendedSet++;

                    // Auditoría (solo si cambió de estado)
                    LogActivityService::log(
                        store: $subscription->store,
                        action: 'subscription_suspended',
                        subject: $subscription,
                        user: null,
                        metadata: [
                            'invoice_id' => $unpaidInvoice->id,
                            'due_at' => $unpaidInvoice->due_at->toIso8601String(),
                            'grace_ends_at' => $graceEndsAt->toIso8601String(),
                        ]
                    );

                    // Enviar notificación de suspensión
                    \App\Services\Notifications\SendNotificationService::sendSubscriptionSuspended(
                        $subscription->store,
                        $subscription
                    );
                }
            }
        }

        if ($pastDueSet > 0 || $suspendedSet > 0 || $reactivated > 0) {
            Log::info('Job EvaluateSubscriptionStatus completado', [
                'past_due_set' => $pastDueSet,
                'suspended_set' => $suspendedSet,
                'reactivated' => $reactivated,
            ]);
        }
    }
}
