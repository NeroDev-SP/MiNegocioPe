<?php

namespace App;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToStore
{
    /**
     * Scope para filtrar por store_id.
     * Usa getTable() para evitar colisiones en joins.
     */
    public function scopeForStore(Builder $query, ?int $storeId = null): Builder
    {
        $storeId ??= auth()->user()?->store_id;

        return $query->where($this->getTable() . '.store_id', $storeId);
    }
}
