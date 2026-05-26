<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NotificationSent extends Model
{
    protected $table = 'notifications_sent';

    protected $fillable = [
        'store_id',
        'notification_type',
        'channel',
        'metadata',
        'sent_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'sent_at' => 'datetime',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }
}
