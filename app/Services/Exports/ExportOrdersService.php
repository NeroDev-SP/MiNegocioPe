<?php

namespace App\Services\Exports;

use App\Models\Order;
use App\Models\Store;

class ExportOrdersService
{
    /**
     * Prepara los datos de órdenes para exportar (CSV).
     * Solo prepara datos, no genera el archivo.
     */
    public static function rows(Store $store): array
    {
        return Order::where('store_id', $store->id)
            ->orderBy('created_at')
            ->get()
            ->map(fn ($order) => [
                'order_id' => $order->id,
                'date' => $order->created_at->toDateString(),
                'customer' => $order->customer_name,
                'subtotal' => $order->subtotal,
                'tax' => $order->tax,
                'total' => $order->total,
                'status' => $order->status->value,
                'payment_status' => $order->payment_status->value,
            ])
            ->toArray();
    }
}

