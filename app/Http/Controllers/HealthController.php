<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Queue;

/**
 * Health Check Controller
 * 
 * Endpoint para monitoreo de salud del sistema.
 * Usado por uptime monitors, load balancers, Kubernetes, etc.
 */
class HealthController extends Controller
{
    /**
     * Health check endpoint.
     * 
     * Verifica conectividad de servicios críticos:
     * - Database
     * - Cache
     * - Queue
     */
    public function index(): JsonResponse
    {
        $status = 'ok';
        $checks = [];

        // Verificar database
        try {
            DB::connection()->getPdo();
            $checks['db'] = true;
        } catch (\Exception $e) {
            $checks['db'] = false;
            $status = 'error';
        }

        // Verificar cache
        try {
            $testKey = 'health_check_' . time();
            Cache::put($testKey, 'ok', 10);
            $checks['cache'] = Cache::get($testKey) === 'ok';
            Cache::forget($testKey);
        } catch (\Exception $e) {
            $checks['cache'] = false;
            $status = 'error';
        }

        // Verificar queue (configuración básica)
        try {
            // Solo verificar que el driver esté configurado
            $queueDriver = config('queue.default');
            $checks['queue'] = !empty($queueDriver);
        } catch (\Exception $e) {
            $checks['queue'] = false;
            $status = 'error';
        }

        return response()->json([
            'status' => $status,
            'db' => $checks['db'] ?? false,
            'cache' => $checks['cache'] ?? false,
            'queue' => $checks['queue'] ?? false,
            'timestamp' => now()->toIso8601String(),
        ], $status === 'ok' ? 200 : 503);
    }
}
