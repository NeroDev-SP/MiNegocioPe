<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SubscriptionInvoice extends Model
{
    protected $fillable = [
        'store_id',
        'subscription_id',
        'period_start',
        'period_end',
        'amount',
        'currency',
        'status',
        'due_at',
        'paid_at',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
        'period_start' => 'date',
        'period_end' => 'date',
        'due_at' => 'datetime',
        'paid_at' => 'datetime',
        'amount' => 'decimal:2',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function subscription()
    {
        return $this->belongsTo(Subscription::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Scope para filtrar por store_id.
     */
    public function scopeForStore($query, int $storeId)
    {
        return $query->where($this->getTable() . '.store_id', $storeId);
    }

    /**
     * Obtiene la etiqueta del período (ej: "Enero 2025").
     */
    public function getPeriodLabelAttribute(): string
    {
        $start = $this->period_start;
        $end = $this->period_end;
        
        if ($start->format('Y-m') === $end->format('Y-m')) {
            // Formatear mes en español
            $months = [
                1 => 'Enero', 2 => 'Febrero', 3 => 'Marzo', 4 => 'Abril',
                5 => 'Mayo', 6 => 'Junio', 7 => 'Julio', 8 => 'Agosto',
                9 => 'Septiembre', 10 => 'Octubre', 11 => 'Noviembre', 12 => 'Diciembre'
            ];
            return $months[$start->month] . ' ' . $start->year;
        }
        
        return $start->format('d/m/Y') . ' - ' . $end->format('d/m/Y');
    }

    /**
     * Verifica si la factura está pendiente.
     */
    public function isPending(): bool
    {
        return $this->status === 'pending';
    }

    /**
     * Verifica si la factura está vencida.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->due_at->isPast();
    }

    /**
     * Obtiene los activity logs relacionados con esta factura.
     */
    public function getActivityLogsAttribute()
    {
        return \App\Models\ActivityLog::where('store_id', $this->store_id)
            ->where('subject_type', SubscriptionInvoice::class)
            ->where('subject_id', $this->id)
            ->latest()
            ->get();
    }
}
