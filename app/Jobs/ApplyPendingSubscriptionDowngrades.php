<?php

namespace App\Jobs;

use App\Models\Subscription;
use App\Services\Subscriptions\SubscriptionChangeService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job para aplicar downgrades pendientes automáticamente.
 * 
 * Se ejecuta diariamente (vía scheduler) y busca suscripciones con:
 * - pending_metadata NOT NULL
 * - renews_at <= now()
 * 
 * Aplica el downgrade usando SubscriptionChangeService::applyPendingDowngrade()
 */
class ApplyPendingSubscriptionDowngrades implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $now = now();

        // Buscar suscripciones con downgrade pendiente y que ya es momento de aplicarlo
        $subscriptions = Subscription::whereNotNull('pending_metadata')
            ->where('renews_at', '<=', $now)
            ->where('is_active', true)
            ->get();

        $applied = 0;
        $failed = 0;

        foreach ($subscriptions as $subscription) {
            try {
                SubscriptionChangeService::applyPendingDowngrade($subscription);
                $applied++;

                Log::info('Downgrade aplicado automáticamente', [
                    'subscription_id' => $subscription->id,
                    'store_id' => $subscription->store_id,
                ]);
            } catch (\Exception $e) {
                $failed++;

                Log::error('Error al aplicar downgrade automático', [
                    'subscription_id' => $subscription->id,
                    'store_id' => $subscription->store_id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        if ($applied > 0 || $failed > 0) {
            Log::info('Job ApplyPendingSubscriptionDowngrades completado', [
                'applied' => $applied,
                'failed' => $failed,
            ]);
        }
    }
}
