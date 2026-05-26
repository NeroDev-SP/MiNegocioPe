<?php

namespace App\Models;

use App\Enums\SubscriptionStatus;
use Illuminate\Database\Eloquent\Model;

class Subscription extends Model
{
    protected $fillable = [
        'store_id',
        'plan_id',
        'status',
        'starts_at',
        'ends_at',
        'renews_at',
        'price_snapshot',
        'currency',
        'is_active',
        'limits_snapshot',
        'metadata',
        'pending_metadata',
    ];

    protected $casts = [
        'starts_at' => 'datetime',
        'ends_at' => 'datetime',
        'renews_at' => 'datetime',
        'price_snapshot' => 'decimal:2',
        'is_active' => 'boolean',
        'limits_snapshot' => 'array',  // OBLIGATORIO para PostgreSQL jsonb
        'metadata' => 'array',         // OBLIGATORIO para PostgreSQL jsonb
        'pending_metadata' => 'array', // OBLIGATORIO para PostgreSQL jsonb
        'status' => SubscriptionStatus::class,
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }

    /**
     * Check if subscription is active
     */
    public function isActive(): bool
    {
        return $this->status === SubscriptionStatus::ACTIVE || $this->status === SubscriptionStatus::TRIAL;
    }

    /**
     * Check if subscription is expired
     */
    public function isExpired(): bool
    {
        return $this->status === SubscriptionStatus::EXPIRED;
    }

    /**
     * Get plan snapshot from metadata (preferred) or limits_snapshot (fallback)
     */
    public function getPlanSnapshot(): ?array
    {
        $metadata = $this->metadata ?? [];
        $limitsSnapshot = $this->limits_snapshot ?? [];

        return $metadata['plan_snapshot']
            ?? $limitsSnapshot['plan_snapshot']
            ?? null;
    }

    /**
     * Get limits from plan snapshot
     */
    public function getLimits(): array
    {
        $planSnapshot = $this->getPlanSnapshot();

        return $planSnapshot['limits']
            ?? $this->limits_snapshot
            ?? [];
    }
}
