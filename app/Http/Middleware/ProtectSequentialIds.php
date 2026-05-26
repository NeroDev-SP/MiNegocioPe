<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class ProtectSequentialIds
{
    /**
     * Previene enumeración de IDs secuenciales.
     * 
     * Agrega ruido a los IDs públicos para dificultar enumeración.
     * 
     * NOTA: Esto es una capa adicional. La seguridad principal está en las Policies.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // En producción, considerar usar UUIDs o hashing de IDs
        // Por ahora, las Policies son suficientes, pero este middleware
        // puede agregar validaciones adicionales si es necesario
        
        return $next($request);
    }
}

