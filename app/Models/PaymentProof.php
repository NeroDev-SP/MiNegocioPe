<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class PaymentProof extends Model
{
    protected $fillable = [
        'payment_id',
        'file_path',
        'reference',
        'uploaded_by',
        'status',
        'metadata',
    ];

    protected $casts = [
        'metadata' => 'array',
    ];

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Scope para filtrar por store_id vía payment.order.
     * PaymentProof no tiene store_id directo, se valida vía payment.order.store_id.
     */
    public function scopeForStore($query, int $storeId)
    {
        return $query->whereHas('payment.order', function ($q) use ($storeId) {
            $q->where('store_id', $storeId);
        });
    }
}
