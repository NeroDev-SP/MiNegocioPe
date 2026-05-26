<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderReceipt extends Model
{
    protected $fillable = [
        'store_id',
        'order_id',
        'payment_id',
        'number',
        'type',
        'currency',
        'subtotal',
        'tax',
        'total',
        'customer_snapshot',
        'items_snapshot',
        'issued_at',
        // Campos SUNAT (se agregarán en migración)
        'sunat_status',
        'sunat_ticket',
        'sunat_response',
        'sunat_xml_path',
        'sunat_cdr_path',
        'sunat_error',
        'sunat_accepted_at',
        // Metadata de entrega
        'delivery_metadata',
    ];

    protected $casts = [
        'number' => 'integer',
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'total' => 'decimal:2',
        'customer_snapshot' => 'array',
        'items_snapshot' => 'array',
        'issued_at' => 'datetime',
        'sunat_response' => 'array',
        'sunat_accepted_at' => 'datetime',
        'delivery_metadata' => 'array',
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function payment()
    {
        return $this->belongsTo(Payment::class);
    }

    /**
     * Scope para filtrar por store_id.
     * Usa getTable() para evitar colisiones en joins.
     */
    public function scopeForStore($query, int $storeId)
    {
        return $query->where($this->getTable() . '.store_id', $storeId);
    }

    /**
     * Formatea el número de boleta según formato legal peruano.
     * Ejemplo: B001-000012
     */
    public function getFormattedNumberAttribute(): string
    {
        // Serie del store o por defecto
        $series = $this->store->sunat_series ?? config('sunat.default_series', 'B001');
        
        // Número formateado con ceros a la izquierda (6 dígitos)
        $number = str_pad($this->number, 6, '0', STR_PAD_LEFT);
        
        return "{$series}-{$number}";
    }
}

