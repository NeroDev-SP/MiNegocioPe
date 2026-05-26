<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreSetting extends Model
{
    protected $fillable = [
        'store_id',
        'logo',
        'hero_image',
        'hero_title',
        'hero_subtitle',
        'show_categories',
        'show_products',
        'show_hero',
        'facebook',
        'instagram',
        'tiktok',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
