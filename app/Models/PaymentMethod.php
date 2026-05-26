<?php

namespace App\Models;

use App\BelongsToStore;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use BelongsToStore;

    protected $fillable = [
        'store_id',
        'code',
        'name',
        'is_manual',
        'is_active',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',  // OBLIGATORIO para PostgreSQL jsonb
        'is_manual' => 'boolean',
        'is_active' => 'boolean',
    ];
}
