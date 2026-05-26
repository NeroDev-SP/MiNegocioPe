<?php

namespace App\Scopes;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Scope;

/**
 * Scope global para filtrar automáticamente por store_id.
 * 
 * ⚠️ IMPORTANTE: Solo usar en modelos donde store_id es obligatorio.
 * 
 * Este scope previene fugas de datos multi-tenant al filtrar
 * automáticamente todas las consultas por el store_id del usuario autenticado.
 */
class StoreScope implements Scope
{
    /**
     * Aplica el scope a una query de Eloquent.
     */
    public function apply(Builder $builder, Model $model): void
    {
        // Solo aplicar si hay usuario autenticado con store_id
        if (auth()->check() && auth()->user()->store_id) {
            $builder->where($model->getTable() . '.store_id', auth()->user()->store_id);
        }
    }

    /**
     * Extiende la query builder con métodos adicionales.
     */
    public function extend(Builder $builder): void
    {
        // Permitir consultas sin el scope cuando sea necesario
        $builder->macro('withoutStoreScope', function (Builder $builder) {
            return $builder->withoutGlobalScope($this);
        });

        // Forzar un store_id específico (útil para admin)
        $builder->macro('forStoreId', function (Builder $builder, int $storeId) {
            return $builder->withoutGlobalScope($this)
                ->where($builder->getModel()->getTable() . '.store_id', $storeId);
        });
    }
}

