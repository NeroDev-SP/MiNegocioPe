<?php

namespace App\Services\Growth;

use App\Models\Store;
use App\Services\Operations\BusinessMetricsService;
use App\Services\Operations\DashboardMetricsService;

/**
 * Upgrade Nudge Service
 * 
 * Genera nudges contextuales para motivar upgrades de plan.
 * Monetización sin ser agresivo - solo muestra valor cuando tiene sentido.
 * 
 * Usa métricas existentes (C9 + C10) sin lógica nueva pesada.
 */
class UpgradeNudgeService
{
    /**
     * Obtiene nudges relevantes para un store.
     * 
     * @param Store $store Tienda
     * @param array|null $metrics Métricas operativas pre-calculadas (opcional)
     * @return array Array de nudges (puede estar vacío)
     */
    public static function getNudges(Store $store, ?array $metrics = null): array
    {
        $nudges = [];

        // Si no se pasaron métricas, calcularlas (fallback)
        if ($metrics === null) {
            $metrics = DashboardMetricsService::getMetrics($store);
        }

        // 1. Nudge por límite de boletas
        $receiptsNudge = self::getReceiptsLimitNudge($store, $metrics);
        if ($receiptsNudge) {
            $nudges[] = $receiptsNudge;
        }

        // 2. Nudge por límite de órdenes
        $ordersNudge = self::getOrdersLimitNudge($store);
        if ($ordersNudge) {
            $nudges[] = $ordersNudge;
        }

        // 3. Nudge por uso alto (80%+)
        $highUsageNudge = self::getHighUsageNudge($store, $metrics);
        if ($highUsageNudge) {
            $nudges[] = $highUsageNudge;
        }

        // Priorizar: solo mostrar el nudge más relevante para no ser agresivo
        return empty($nudges) ? [] : [self::prioritizeNudge($nudges)];
    }

    /**
     * Genera nudge cuando está cerca del límite de boletas.
     */
    protected static function getReceiptsLimitNudge(Store $store, array $metrics): ?array
    {
        $planMetrics = $metrics['plan_metrics'] ?? [];

        $used = $planMetrics['receipts_used'] ?? 0;
        $limit = $planMetrics['receipts_limit'] ?? null;
        $planName = $planMetrics['plan_name'] ?? null;

        // Solo si tiene límite (no ilimitado)
        if ($limit === null || $planName === 'Business') {
            return null;
        }

        $remaining = $limit - $used;
        $percentage = $planMetrics['receipts_percentage'] ?? 0;

        // Si está usando 80% o más, mostrar nudge
        if ($percentage >= 80 && $remaining > 0) {
            $nextPlan = self::getNextPlan($planName);

            return [
                'type' => 'receipts_limit',
                'priority' => $remaining <= 10 ? 'high' : 'medium',
                'title' => $remaining <= 10
                    ? "Solo te quedan {$remaining} boletas este mes"
                    : "Has usado el {$percentage}% de tus boletas",
                'message' => $nextPlan
                    ? "El plan {$nextPlan} elimina este límite"
                    : "Actualiza tu plan para continuar emitiendo boletas",
                'cta' => 'Ver planes',
                'cta_link' => '/panel/billing',
            ];
        }

        return null;
    }

    /**
     * Genera nudge cuando está cerca del límite de órdenes.
     */
    protected static function getOrdersLimitNudge(Store $store): ?array
    {
        $subscription = $store->subscription;
        if (!$subscription) {
            return null;
        }

        $metadata = $subscription->metadata ?? [];
        $planSnapshot = $metadata['plan_snapshot'] ?? [];
        $ordersLimit = $planSnapshot['max_orders_per_month'] ?? null;
        $planName = $planSnapshot['name'] ?? null;

        // Solo si tiene límite
        if ($ordersLimit === null || $planName === 'Business') {
            return null;
        }

        // Contar órdenes del mes actual
        $monthStart = \Carbon\Carbon::now()->startOfMonth();
        $ordersCount = \App\Models\Order::where('store_id', $store->id)
            ->whereDate('created_at', '>=', $monthStart)
            ->count();

        $remaining = $ordersLimit - $ordersCount;
        $percentage = $ordersLimit > 0 ? ($ordersCount / $ordersLimit) * 100 : 0;

        // Si está usando 80% o más
        if ($percentage >= 80 && $remaining > 0) {
            $nextPlan = self::getNextPlan($planName);

            return [
                'type' => 'orders_limit',
                'priority' => $remaining <= 20 ? 'high' : 'medium',
                'title' => $remaining <= 20
                    ? "Solo te quedan {$remaining} órdenes este mes"
                    : "Has usado el " . round($percentage, 1) . "% de tus órdenes",
                'message' => $nextPlan
                    ? "El plan {$nextPlan} elimina este límite"
                    : "Actualiza tu plan para continuar creando órdenes",
                'cta' => 'Ver planes',
                'cta_link' => '/panel/billing',
            ];
        }

        return null;
    }

    /**
     * Genera nudge cuando tiene uso alto general.
     */
    protected static function getHighUsageNudge(Store $store, array $metrics): ?array
    {
        $planMetrics = $metrics['plan_metrics'] ?? [];

        $planName = $planMetrics['plan_name'] ?? null;
        $percentage = $planMetrics['receipts_percentage'] ?? 0;

        // Si está usando consistentemente 90%+ y no es Business
        if ($percentage >= 90 && $planName !== 'Business' && $planName !== null) {
            $nextPlan = self::getNextPlan($planName);

            if ($nextPlan) {
                return [
                    'type' => 'high_usage',
                    'priority' => 'low',
                    'title' => "Estás aprovechando al máximo tu plan",
                    'message' => "El plan {$nextPlan} te da más espacio para crecer",
                    'cta' => 'Ver planes',
                    'cta_link' => '/panel/billing',
                ];
            }
        }

        return null;
    }

    /**
     * Obtiene el siguiente plan disponible.
     * 
     * @param string|null $currentPlan Plan actual
     * @return string|null Nombre del siguiente plan
     */
    protected static function getNextPlan(?string $currentPlan): ?string
    {
        $plans = [
            'Starter' => 'Pro',
            'Pro' => 'Business',
        ];

        return $plans[$currentPlan] ?? null;
    }

    /**
     * Prioriza nudges: devuelve el más relevante.
     * 
     * @param array $nudges Array de nudges
     * @return array Nudge priorizado
     */
    protected static function prioritizeNudge(array $nudges): array
    {
        // Prioridad: high > medium > low
        $priorityOrder = ['high' => 3, 'medium' => 2, 'low' => 1];

        usort($nudges, function ($a, $b) use ($priorityOrder) {
            $priorityA = $priorityOrder[$a['priority']] ?? 0;
            $priorityB = $priorityOrder[$b['priority']] ?? 0;

            if ($priorityA !== $priorityB) {
                return $priorityB - $priorityA; // Descendente
            }

            // Si misma prioridad, preferir receipts_limit > orders_limit > high_usage
            $typeOrder = ['receipts_limit' => 3, 'orders_limit' => 2, 'high_usage' => 1];
            $typeA = $typeOrder[$a['type']] ?? 0;
            $typeB = $typeOrder[$b['type']] ?? 0;

            return $typeB - $typeA;
        });

        return $nudges[0];
    }
}

