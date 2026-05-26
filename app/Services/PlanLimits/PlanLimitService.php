<?php

namespace App\Services\PlanLimits;

use App\Models\Store;
use App\Models\Subscription;
use App\Enums\SubscriptionStatus;
use Carbon\Carbon;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class PlanLimitService
{
    /**
     * Verifica si una tienda puede realizar una acción según su plan.
     */
    public static function can(string $action, Store $store): bool
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            Log::warning('Store sin suscripción', ['store_id' => $store->id]);
            return false;
        }

        // Solo suscripciones activas o en trial pueden realizar acciones
        if (!in_array($subscription->status, [SubscriptionStatus::ACTIVE, SubscriptionStatus::TRIAL])) {
            return false;
        }

        $limit = self::getLimit($action, $subscription);

        // Si el límite es null, es ilimitado
        if ($limit === null) {
            return true;
        }

        $usage = self::getUsage($action, $store);

        return $usage < $limit;
    }

    /**
     * Obtiene el límite configurado para una acción según el plan.
     */
    public static function getLimit(string $action, Subscription $subscription): ?int
    {
        $limits = $subscription->limits_snapshot ?? [];
        
        // Mapear acciones a claves de límite
        $limitKeys = [
            'receipts_per_month' => 'receipts_per_month',
            'orders_per_month' => 'orders_per_month',
            'products' => 'products',
        ];

        $limitKey = $limitKeys[$action] ?? null;
        
        if (!$limitKey) {
            return null; // Acción sin límite definido
        }

        return $limits[$limitKey] ?? null;
    }

    /**
     * Obtiene el uso actual de una acción en el mes actual.
     */
    public static function getUsage(string $action, Store $store): int
    {
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        switch ($action) {
            case 'receipts_per_month':
                return \App\Models\OrderReceipt::where('store_id', $store->id)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count();

            case 'orders_per_month':
                return \App\Models\Order::where('store_id', $store->id)
                    ->whereBetween('created_at', [$monthStart, $monthEnd])
                    ->count();

            case 'products':
                return \App\Models\Product::where('store_id', $store->id)
                    ->whereNull('deleted_at')
                    ->count();

            default:
                return 0;
        }
    }

    /**
     * Obtiene el uso restante de una acción.
     */
    public static function remaining(string $action, Store $store): ?int
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            return null;
        }

        $limit = self::getLimit($action, $subscription);

        if ($limit === null) {
            return null; // Ilimitado
        }

        $usage = self::getUsage($action, $store);

        return max(0, $limit - $usage);
    }

    /**
     * Verifica y lanza excepción si se excedió el límite.
     */
    public static function enforce(string $action, Store $store): void
    {
        if (!self::can($action, $store)) {
            $limit = self::getLimit($action, $store->subscription);
            $usage = self::getUsage($action, $store);

            throw new RuntimeException(
                "Límite de plan excedido para {$action}. " .
                "Uso: {$usage} / Límite: " . ($limit ?? 'ilimitado')
            );
        }
    }
}

