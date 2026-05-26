<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Plan extends Model
{
    protected $fillable = [
        'name',
        'code',
        'price_monthly', // Corregido: era 'price'
        'max_products',
        'max_categories',
        'max_orders_per_month',
        'features',
        'is_active',
    ];

    protected $casts = [
        'price_monthly' => 'decimal:2',
        'features' => 'array',  // OBLIGATORIO para PostgreSQL jsonb
        'is_active' => 'boolean',
        'max_products' => 'integer',
        'max_categories' => 'integer',
        'max_orders_per_month' => 'integer',
    ];

    /**
     * Compatibility getter for legacy code that uses ->price
     */
    public function getPriceAttribute()
    {
        return $this->price_monthly;
    }

    /**
     * Get limits array for compatibility with services
     */
    public function getLimitsAttribute(): array
    {
        return [
            'max_products' => $this->max_products,
            'max_categories' => $this->max_categories,
            'max_orders_per_month' => $this->max_orders_per_month,
        ];
    }

    /**
     * Get currency for compatibility (hardcoded for Peru market)
     */
    public function getCurrencyAttribute(): string
    {
        return 'PEN';
    }

    public function subscriptions()
    {
        return $this->hasMany(Subscription::class);
    }
}
