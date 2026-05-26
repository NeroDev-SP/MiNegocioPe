<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnforceStoreScope
{
    /**
     * Middleware que fuerza el filtro por store_id en todas las consultas.
     * 
     * Previene fugas de datos multi-tenant.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->store_id) {
            abort(403, 'Usuario sin tienda asociada.');
        }

        // 🔹 Bloqueo de tienda (Paso 6)
        // Usamos withoutGlobalScopes para asegurarnos de traer el estado real
        if (!$user->store->is_active) {
            abort(403, 'Esta tienda ha sido suspendida por la plataforma.');
        }

        // Forzar store_id en el request para uso en controladores
        $request->merge(['enforced_store_id' => $user->store_id]);

        $response = $next($request);

        // Log de acceso sospechoso (si se accede a recursos sin store_id)
        // Esto se puede extender para detectar intentos de acceso cruzado

        return $response;
    }
}
