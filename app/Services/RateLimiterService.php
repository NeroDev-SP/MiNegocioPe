<?php

namespace App\Services;

use App\Exceptions\TooManyOperationsException;
use App\Models\Store;
use Illuminate\Support\Facades\Cache;

/**
 * Rate Limiter Service (Dominio, no solo HTTP)
 * 
 * Protege contra spam, costos excesivos y bloqueos por proveedor.
 * 
 * Backend:
 * - Redis si CACHE_DRIVER=redis
 * - Fallback a file/database si no hay Redis
 * 
 * Scope por store (multi-tenant seguro).
 */
class RateLimiterService
{
    /**
     * Registra un hit y valida límite.
     * 
     * Lanza TooManyOperationsException si excede el límite.
     * 
     * @param Store $store Tienda
     * @param string $key Clave de la acción (ej: 'receipt.whatsapp', 'sunat.send')
     * @param int $maxAttempts Máximo de intentos permitidos
     * @param int $decaySeconds Ventana de tiempo en segundos
     * @throws TooManyOperationsException
     */
    public static function hit(
        Store $store,
        string $key,
        int $maxAttempts,
        int $decaySeconds
    ): void {
        $cacheKey = self::key($store->id, $key);

        $attempts = Cache::increment($cacheKey);

        if ($attempts === 1) {
            Cache::put($cacheKey, 1, $decaySeconds);
        }

        if ($attempts > $maxAttempts) {
            throw new TooManyOperationsException(
                "Rate limit excedido para {$key}"
            );
        }
    }

    /**
     * Genera la clave de cache para rate limiting.
     */
    protected static function key(int $storeId, string $key): string
    {
        return "store:{$storeId}:rate:{$key}";
    }
}

