<?php

namespace App\Jobs;

use App\Enums\SubscriptionStatus;
use App\Models\Subscription;
use App\Services\Billing\CreateSubscriptionInvoiceService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

/**
 * Job para generar facturas mensuales de suscripciones automáticamente.
 * 
 * Se ejecuta diariamente y busca suscripciones activas que necesitan facturación:
 * - now() >= renews_at
 * - status = ACTIVE
 * 
 * Genera invoices usando CreateSubscriptionInvoiceService (idempotente).
 * NO cobra automáticamente.
 */
class GenerateMonthlySubscriptionInvoices implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $now = now();

        // Buscar suscripciones activas que necesitan facturación
        $subscriptions = Subscription::where('status', SubscriptionStatus::ACTIVE)
            ->where('is_active', true)
            ->where('renews_at', '<=', $now)
            ->get();

        $generated = 0;
        $skipped = 0;
        $failed = 0;

        foreach ($subscriptions as $subscription) {
            try {
                // Generar invoice (idempotente, no duplica)
                CreateSubscriptionInvoiceService::create($subscription);
                $generated++;

                Log::info('Factura mensual generada', [
                    'subscription_id' => $subscription->id,
                    'store_id' => $subscription->store_id,
                    'period_start' => $subscription->starts_at->toDateString(),
                    'period_end' => $subscription->ends_at->toDateString(),
                ]);
            } catch (\Exception $e) {
                // Si ya existe (idempotencia), no es un error
                if (str_contains($e->getMessage(), 'duplicate') || str_contains($e->getMessage(), 'already exists')) {
                    $skipped++;
                } else {
                    $failed++;

                    Log::error('Error al generar factura mensual', [
                        'subscription_id' => $subscription->id,
                        'store_id' => $subscription->store_id,
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        if ($generated > 0 || $skipped > 0 || $failed > 0) {
            Log::info('Job GenerateMonthlySubscriptionInvoices completado', [
                'generated' => $generated,
                'skipped' => $skipped,
                'failed' => $failed,
            ]);
        }
    }
}
