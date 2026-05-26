<?php

namespace App\Services\Security;

use App\Models\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class RateLimitService
{
    /**
     * Verifica y aplica rate limiting para una acción.
     * 
     * Retorna true si está permitido, lanza excepción si excede límite.
     */
    public static function check(
        Store $store,
        string $action,
        int $maxAttempts,
        int $windowSeconds = 3600
    ): bool {
        $key = "rate_limit:{$store->id}:{$action}";
        
        $attempts = Cache::get($key, 0);
        
        if ($attempts >= $maxAttempts) {
            Log::warning('Rate limit excedido', [
                'store_id' => $store->id,
                'action' => $action,
                'attempts' => $attempts,
                'max' => $maxAttempts,
            ]);
            
            throw new RuntimeException(
                "Límite de {$maxAttempts} intentos por hora excedido para: {$action}. " .
                "Intenta nuevamente más tarde."
            );
        }
        
        // Incrementar contador
        Cache::put($key, $attempts + 1, now()->addSeconds($windowSeconds));
        
        return true;
    }

    /**
     * Obtiene el número de intentos actuales para una acción.
     */
    public static function getAttempts(Store $store, string $action): int
    {
        $key = "rate_limit:{$store->id}:{$action}";
        return Cache::get($key, 0);
    }

    /**
     * Resetea el contador de rate limit (útil para tests o admin).
     */
    public static function reset(Store $store, string $action): void
    {
        $key = "rate_limit:{$store->id}:{$action}";
        Cache::forget($key);
    }
}

