<?php

namespace App\Models;

use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Payment extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'order_id',
        'payment_method_id',
        'subscription_invoice_id',
        'method',
        'status',
        'reference',
        'paid_at',
        'amount',
        'currency',
        'provider',
        'metadata',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'paid_at' => 'datetime',
        'metadata' => 'array',
        'status' => PaymentStatus::class,
    ];

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function paymentMethod()
    {
        return $this->belongsTo(PaymentMethod::class);
    }

    public function proofs()
    {
        return $this->hasMany(PaymentProof::class);
    }

    public function subscriptionInvoice()
    {
        return $this->belongsTo(SubscriptionInvoice::class);
    }

    /**
     * Scope para filtrar por store_id.
     * Payment no tiene store_id directo, se valida vía order.store_id o subscription_invoice.store_id.
     */
    public function scopeForStore($query, int $storeId)
    {
        return $query->where(function ($q) use ($storeId) {
            // Pagos de órdenes
            $q->whereHas('order', function ($subQ) use ($storeId) {
                $subQ->where('store_id', $storeId);
            })
            // O pagos de facturas de suscripción
            ->orWhereHas('subscriptionInvoice', function ($subQ) use ($storeId) {
                $subQ->where('store_id', $storeId);
            });
        });
    }
}
