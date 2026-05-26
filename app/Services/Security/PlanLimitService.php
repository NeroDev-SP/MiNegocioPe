<?php

namespace App\Services\Security;

use App\Models\Store;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PlanLimitService
{
    /**
     * Verifica si una tienda puede realizar una acción según su plan.
     * 
     * Lanza excepción si excede el límite.
     */
    public static function checkLimit(Store $store, string $action): void
    {
        $subscription = $store->subscription;
        
        if (!$subscription) {
            throw new RuntimeException('La tienda no tiene suscripción activa.');
        }

        $plan = $subscription->plan;
        $limits = $plan->limits ?? [];

        // Obtener límite para la acción
        $limit = $limits[$action] ?? null;

        // Si no hay límite definido, permitir (unlimited)
        if ($limit === null) {
            return;
        }

        // Si es -1 o 'unlimited', permitir
        if ($limit === -1 || $limit === 'unlimited') {
            return;
        }

        // Contar uso actual (mes actual)
        $usage = self::getUsage($store, $action);

        if ($usage >= $limit) {
            Log::warning('Límite de plan excedido', [
                'store_id' => $store->id,
                'action' => $action,
                'usage' => $usage,
                'limit' => $limit,
                'plan' => $plan->name,
            ]);

            throw new RuntimeException(
                "Límite de {$limit} {$action} por mes excedido. " .
                "Actualiza tu plan para continuar."
            );
        }
    }

    /**
     * Obtiene el uso actual de una acción en el mes actual.
     */
    public static function getUsage(Store $store, string $action): int
    {
        $monthStart = Carbon::now()->startOfMonth();

        return match ($action) {
            'receipts_per_month' => \App\Models\OrderReceipt::where('store_id', $store->id)
                ->where('created_at', '>=', $monthStart)
                ->count(),
            
            'orders_per_month' => \App\Models\Order::where('store_id', $store->id)
                ->where('created_at', '>=', $monthStart)
                ->count(),
            
            'products' => \App\Models\Product::where('store_id', $store->id)
                ->whereNull('deleted_at')
                ->count(),
            
            default => 0,
        };
    }

    /**
     * Obtiene información del límite y uso para una acción.
     */
    public static function getLimitInfo(Store $store, string $action): array
    {
        $subscription = $store->subscription;
        
        if (!$subscription) {
            return [
                'limit' => null,
                'usage' => 0,
                'remaining' => null,
                'percentage' => 0,
            ];
        }

        $plan = $subscription->plan;
        $limits = $plan->limits ?? [];
        $limit = $limits[$action] ?? null;
        $usage = self::getUsage($store, $action);

        $remaining = null;
        $percentage = 0;

        if ($limit !== null && $limit !== -1 && $limit !== 'unlimited') {
            $remaining = max(0, $limit - $usage);
            $percentage = $limit > 0 ? round(($usage / $limit) * 100, 1) : 0;
        }

        return [
            'limit' => $limit,
            'usage' => $usage,
            'remaining' => $remaining,
            'percentage' => $percentage,
            'plan' => $plan->name,
        ];
    }
}

