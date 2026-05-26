<?php

namespace App\Services\Exports;

use App\Models\Payment;
use App\Models\Store;

class ExportPaymentsService
{
    /**
     * Prepara los datos de pagos para exportar (CSV).
     * Solo prepara datos, no genera el archivo.
     */
    public static function rows(Store $store): array
    {
        return Payment::whereHas('order', function ($q) use ($store) {
                $q->where('store_id', $store->id);
            })
            ->orderBy('created_at')
            ->get()
            ->map(fn ($payment) => [
                'payment_id' => $payment->id,
                'order_id' => $payment->order_id,
                'method' => $payment->paymentMethod->name ?? ($payment->method ?? '-'),
                'amount' => $payment->amount,
                'status' => $payment->status->value,
                'date' => $payment->created_at->toDateString(),
                'paid_at' => $payment->paid_at?->toDateString(),
            ])
            ->toArray();
    }
}

