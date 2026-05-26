<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StoreAbout extends Model
{
    protected $fillable = [
        'store_id',
        'template',
        'business_description',
        'story',
        'mission',
        'vision',
        'hero_image',
        'is_published',
        'published_at',
    ];

    protected $casts = [
        'is_published' => 'boolean',
        'published_at' => 'datetime',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
