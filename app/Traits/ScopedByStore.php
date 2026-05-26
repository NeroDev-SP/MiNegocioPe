<?php

namespace App\Traits;

use Illuminate\Database\Eloquent\Builder;

trait ScopedByStore
{
    /**
     * Scope global que fuerza filtro por store_id.
     * 
     * ⚠️ CRÍTICO: Previene fugas de datos multi-tenant.
     * 
     * Se aplica automáticamente a todas las consultas del modelo.
     */
    protected static function bootScopedByStore(): void
    {
        // Aplicar scope global solo si hay usuario autenticado con store_id
        static::addGlobalScope('store', function (Builder $builder) {
            if (auth()->check() && auth()->user()->store_id) {
                $builder->where($builder->getModel()->getTable() . '.store_id', auth()->user()->store_id);
            }
        });
    }
}

