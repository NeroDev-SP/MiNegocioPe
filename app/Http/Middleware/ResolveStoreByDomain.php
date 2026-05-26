<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Store;
use Illuminate\Support\Facades\Log;

/**
 * Resuelve la tienda actual basándose en el subdominio de la petición.
 *
 * Fuente de verdad: Subdominio (ej: mi-negocio-demo.minegocio.pe)
 *
 * Este middleware NO debe:
 * - Crear tiendas
 * - Redirigir
 * - Hacer lógica de frontend
 * - Afectar otros tenants
 *
 * Solo resuelve la tienda actual. Nada más.
 */
class ResolveStoreByDomain
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Obtener el host actual de la request
        $host = $request->getHost();

        // Log para debugging
        Log::debug("ResolveStoreByDomain: Host detectado", ["host" => $host]);

        // 2. Ignorar rutas de sistema (admin, panel, login, etc.)
        $path = $request->path();
        $systemPaths = [
            "login",
            "register",
            "password",
            "admin",
            "panel",
            "health",
            "api",
            "_debugbar",
        ];

        foreach ($systemPaths as $systemPath) {
            if (
                $path === $systemPath ||
                str_starts_with($path, $systemPath . "/")
            ) {
                Log::debug(
                    "ResolveStoreByDomain: Ruta de sistema detectada, sin resolver tienda",
                    ["path" => $path],
                );
                return $next($request);
            }
        }

        // 3. Obtener el dominio base configurado
        $appUrl = config("app.url");
        $baseDomain = parse_url($appUrl, PHP_URL_HOST);

        // Si no se pudo parsear el dominio, usar fallback
        if (!$baseDomain) {
            $baseDomain = "localhost";
        }

        Log::debug("ResolveStoreByDomain: Dominio base", [
            "base_domain" => $baseDomain,
        ]);

        // 4. Si es el dominio principal (sin subdominio), continuar sin resolver tienda
        // Esto permite que la landing page funcione
        if (
            $host === $baseDomain ||
            $host === "localhost" ||
            $host === "127.0.0.1"
        ) {
            Log::debug(
                "ResolveStoreByDomain: Dominio principal detectado, sin resolver tienda",
            );
            return $next($request);
        }

        // 5. Extraer el subdominio (slug de la tienda)
        // Ejemplo: mi-negocio-demo.minegocio.pe -> mi-negocio-demo
        $slug = str_replace("." . $baseDomain, "", $host);

        // Validar que sea un slug válido (solo contiene el subdominio)
        // Si todavía contiene puntos, no es un subdominio válido de primer nivel
        if (str_contains($slug, ".")) {
            Log::warning(
                "ResolveStoreByDomain: Subdominio inválido (contiene puntos)",
                [
                    "host" => $host,
                    "extracted_slug" => $slug,
                ],
            );

            abort(404, "Tienda no encontrada.");
        }

        Log::debug("ResolveStoreByDomain: Slug extraído", ["slug" => $slug]);

        // 6. Buscar la tienda cumpliendo TODAS estas condiciones:
        // - slug coincide
        // - is_active = true
        // - deleted_at IS NULL (SoftDeletes lo maneja automáticamente)
        try {
            $store = Store::where("slug", $slug)
                ->where("is_active", true)
                ->whereNull("deleted_at")
                ->first();

            Log::debug("ResolveStoreByDomain: Búsqueda completada", [
                "slug" => $slug,
                "found" => $store ? true : false,
                "store_id" => $store?->id,
                "store_name" => $store?->name,
            ]);
        } catch (\Exception $e) {
            Log::error("ResolveStoreByDomain: Error en búsqueda de tienda", [
                "slug" => $slug,
                "error" => $e->getMessage(),
                "trace" => $e->getTraceAsString(),
            ]);

            // Abort explícito para evitar que Nginx espere eternamente
            abort(500, "Error interno al buscar la tienda.");
        }

        // 7. Si la tienda no existe o no cumple condiciones: tratarla como inexistente
        // IMPORTANTE: Hacer abort() explícito para que Nginx reciba respuesta inmediata
        if (!$store) {
            Log::warning(
                "ResolveStoreByDomain: Tienda no encontrada o inactiva",
                [
                    "slug" => $slug,
                    "host" => $host,
                ],
            );

            // Abort con código 404 explícito
            // Esto previene el 504 Gateway Timeout en Nginx
            abort(404, "Tienda no encontrada o inactiva.");
        }

        // 8. Registrar la tienda en el Service Container de Laravel
        // Esto permite acceder globalmente en esta request con: app('currentStore')
        app()->instance("currentStore", $store);

        Log::info("ResolveStoreByDomain: Tienda resuelta correctamente", [
            "store_id" => $store->id,
            "store_name" => $store->name,
            "store_slug" => $store->slug,
        ]);

        return $next($request);
    }
}
