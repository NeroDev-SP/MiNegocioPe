<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Forzar esquema y puerto correcto para URLs
        if (
            config("app.env") === "local" ||
            config("app.env") === "development"
        ) {
            \Illuminate\Support\Facades\URL::forceScheme("http");
            // Forzar que las URLs incluyan el puerto 8000
            \Illuminate\Support\Facades\URL::forceRootUrl(config("app.url"));
        }

        // Monitor de Queries Lentas (Fase 1 Blindaje)
        \Illuminate\Support\Facades\DB::listen(function ($query) {
            if ($query->time > 500) {
                // 500ms
                \Illuminate\Support\Facades\Log::warning(
                    "Slow query detected",
                    [
                        "sql" => $query->sql,
                        "bindings" => $query->bindings,
                        "time_ms" => $query->time,
                        "url" => request()->fullUrl(),
                    ],
                );
            }
        });
    }
}
