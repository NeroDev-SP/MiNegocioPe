<?php

if (!function_exists("currentStore")) {
    /**
     * Obtiene la tienda actual resuelta por el middleware ResolveStoreByDomain.
     *
     * @return \App\Models\Store|null
     */
    function currentStore(): ?\App\Models\Store
    {
        // Verificar si existe en el container antes de intentar acceder
        if (!app()->bound("currentStore")) {
            return null;
        }

        return app("currentStore");
    }
}

if (!function_exists("hasCurrentStore")) {
    /**
     * Verifica si hay una tienda actual en el contexto.
     *
     * @return bool
     */
    function hasCurrentStore(): bool
    {
        return app()->bound("currentStore") && app("currentStore") !== null;
    }
}

if (!function_exists("requireCurrentStore")) {
    /**
     * Obtiene la tienda actual o falla con 404 si no existe.
     * Útil para rutas que REQUIEREN una tienda.
     *
     * @return \App\Models\Store
     * @throws \Symfony\Component\HttpKernel\Exception\NotFoundHttpException
     */
    function requireCurrentStore(): \App\Models\Store
    {
        $store = currentStore();

        if (!$store) {
            abort(
                404,
                "Tienda no encontrada. Esta página solo funciona en subdominios de tienda.",
            );
        }

        return $store;
    }
}
