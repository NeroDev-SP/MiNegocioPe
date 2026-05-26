<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ActivityLog extends Model
{
    protected $fillable = [
        'store_id',
        'user_id',
        'subject_type',
        'subject_id',
        'action',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function subject()
    {
        return $this->morphTo();
    }

    /**
     * Scope para filtrar por store_id.
     * Usa getTable() para evitar colisiones en joins.
     */
    public function scopeForStore($query, int $storeId)
    {
        return $query->where($this->getTable() . '.store_id', $storeId);
    }
}
