<?php

namespace App\Services;

use App\Models\Store;
use App\Exceptions\PlanLimitExceededException;

/**
 * Plan Limits Service
 * 
 * Verifica límites del plan basado en snapshot congelado al momento de contratar.
 * 
 * Fuente de verdad: subscription.metadata.plan_snapshot (o limits_snapshot como fallback)
 */
class PlanLimitsService
{
    /**
     * Verifica que una operación esté dentro del límite del plan.
     * 
     * @param Store $store Tienda
     * @param string $metric Métrica (ej: 'receipts_per_month', 'orders_per_month')
     * @param int $currentCount Cantidad actual usada
     * @param int $amountToAdd Cantidad a agregar (default: 1)
     * @throws PlanLimitExceededException
     */
    public static function ensureWithinLimit(
        Store $store,
        string $metric,
        int $currentCount,
        int $amountToAdd = 1
    ): void {
        $subscription = $store->subscription;

        if (!$subscription) {
            // Sin suscripción → permitir (podría lanzar excepción según tu lógica)
            return;
        }

        // Buscar plan_snapshot en metadata (preferido), o limits_snapshot como fallback
        $metadata = $subscription->metadata ?? [];
        $limitsSnapshot = $subscription->limits_snapshot ?? [];
        
        // Prioridad: metadata.plan_snapshot > limits_snapshot.plan_snapshot > limits_snapshot directo
        $planSnapshot = $metadata['plan_snapshot'] 
            ?? $limitsSnapshot['plan_snapshot'] 
            ?? $limitsSnapshot;

        $limit = $planSnapshot["max_{$metric}"] ?? null;

        // Sin límite definido → ilimitado
        if ($limit === null) {
            return;
        }

        if (($currentCount + $amountToAdd) > $limit) {
            $planName = $planSnapshot['name'] ?? 'tu plan';
            throw new PlanLimitExceededException(
                "Has alcanzado el límite de {$metric} de tu plan {$planName} ({$limit})."
            );
        }
    }
}

