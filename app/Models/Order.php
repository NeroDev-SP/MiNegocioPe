<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\BelongsToStore;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * ⚠️ ARQUITECTURA: Las órdenes NO deben crearse directamente.
 *
 * Usar siempre: CreateOrderService::execute($store, $items, $customerData)
 *
 * Esto garantiza:
 * - Validación de tienda activa
 * - Cálculo fiscal correcto
 * - Snapshots de productos
 * - Transaccionalidad
 */
class Order extends Model
{
    use SoftDeletes, BelongsToStore;

    protected $fillable = [
        'store_id',
        'order_number', // Número visible por tienda (#1, #2, #3...)
        'customer_name',
        'customer_phone',
        'customer_email',
        'status',
        'payment_status',
        'currency',
        'subtotal',
        'tax',
        'tax_rate',
        'tax_exempt_reason',
        'total',
        'document_type',
        'document_number',
        'billing_name',
        'billing_document',
        'billing_document',
        'billing_address',
        'notes',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'tax' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'total' => 'decimal:2',
        'status' => OrderStatus::class,
        'payment_status' => PaymentStatus::class,
    ];

    public function store()
    {
        return $this->belongsTo(Store::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function receipt()
    {
        return $this->hasOne(OrderReceipt::class);
    }

    /**
     * Verifica si la orden está pagada.
     */
    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::PAID;
    }

    /**
     * Obtiene el número de pedido formateado para mostrar al cliente.
     * 
     * Ejemplo: #0001, #0042, #1234
     */
    public function getFormattedOrderNumber(): string
    {
        if (!$this->order_number) {
            // Fallback al ID si no hay order_number (pedidos antiguos)
            return '#' . str_pad($this->id, 4, '0', STR_PAD_LEFT);
        }

        return '#' . str_pad($this->order_number, 4, '0', STR_PAD_LEFT);
    }

    /**
     * Genera el siguiente número de pedido para una tienda.
     * 
     * ARQUITECTURA MULTI-TENANT:
     * - Cada tienda tiene su propia secuencia de numeración
     * - Se reinicia en 1 para cada tienda
     * - Usa MAX() + 1 para obtener el siguiente número
     * 
     * @param int $storeId
     * @return int
     */
    public static function getNextOrderNumber(int $storeId): int
    {
        // Obtener el máximo order_number de la tienda
        $maxOrderNumber = static::where('store_id', $storeId)
            ->max('order_number');

        // Si no hay pedidos previos, empezar en 1
        return $maxOrderNumber ? $maxOrderNumber + 1 : 1;
    }
}
