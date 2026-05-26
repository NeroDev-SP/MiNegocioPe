<?php

namespace App\Services\RateLimit;

use App\Models\Store;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;

class RateLimiterService
{
    /**
     * Verifica si una acción puede ejecutarse según el rate limit configurado.
     * 
     * Retorna true si puede ejecutarse, false si excedió el límite.
     */
    public static function can(string $action, Store $store, int $maxAttempts, int $decayMinutes = 60): bool
    {
        $key = self::getKey($action, $store->id);
        $attempts = Cache::get($key, 0);

        if ($attempts >= $maxAttempts) {
            Log::warning('Rate limit excedido', [
                'action' => $action,
                'store_id' => $store->id,
                'attempts' => $attempts,
                'max' => $maxAttempts,
            ]);
            return false;
        }

        // Incrementar contador
        Cache::put($key, $attempts + 1, now()->addMinutes($decayMinutes));

        return true;
    }

    /**
     * Obtiene el número de intentos restantes.
     */
    public static function remaining(string $action, Store $store, int $maxAttempts): int
    {
        $key = self::getKey($action, $store->id);
        $attempts = Cache::get($key, 0);

        return max(0, $maxAttempts - $attempts);
    }

    /**
     * Resetea el contador de rate limit (útil para tests o admin).
     */
    public static function reset(string $action, Store $store): void
    {
        $key = self::getKey($action, $store->id);
        Cache::forget($key);
    }

    /**
     * Genera la clave de cache para rate limiting.
     */
    protected static function getKey(string $action, int $storeId): string
    {
        $date = now()->format('Y-m-d-H');
        return "rate_limit:{$action}:store_{$storeId}:{$date}";
    }

    /**
     * Configuraciones de rate limit por acción.
     */
    public static function getConfig(string $action): array
    {
        $configs = [
            'whatsapp_send' => [
                'max_attempts' => config('rate_limit.whatsapp_per_hour', 50),
                'decay_minutes' => 60,
            ],
            'email_send' => [
                'max_attempts' => config('rate_limit.email_per_hour', 100),
                'decay_minutes' => 60,
            ],
            'sunat_retry' => [
                'max_attempts' => config('rate_limit.sunat_per_day', 100),
                'decay_minutes' => 1440, // 24 horas
            ],
            'receipt_resend' => [
                'max_attempts' => config('rate_limit.receipt_resend_per_hour', 20),
                'decay_minutes' => 60,
            ],
        ];

        return $configs[$action] ?? [
            'max_attempts' => 60,
            'decay_minutes' => 60,
        ];
    }
}

