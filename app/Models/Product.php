<?php

namespace App\Models;

use App\BelongsToStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use SoftDeletes, BelongsToStore;

    protected $fillable = [
        'store_id',
        'name',
        'description',
        'notes',
        'price',
        'stock',
        'is_digital',
        'is_active',
        'sku',
        'currency',
        'tax_rate',
        'is_tax_included',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'stock' => 'integer',
        'is_digital' => 'boolean',
        'is_active' => 'boolean',
        'tax_rate' => 'decimal:2',
        'is_tax_included' => 'boolean',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function categories()
    {
        return $this->belongsToMany(Category::class)->withTimestamps();
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class);
    }
}
