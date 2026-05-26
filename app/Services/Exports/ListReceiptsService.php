<?php

namespace App\Services\Exports;

use App\Models\OrderReceipt;
use App\Models\Store;
use Illuminate\Support\Facades\Storage;

class ListReceiptsService
{
    /**
     * Lista todas las boletas de una tienda con información de disponibilidad de PDF.
     * NO regenera PDFs, solo verifica si existen.
     */
    public static function list(Store $store): array
    {
        return OrderReceipt::where('store_id', $store->id)
            ->orderBy('created_at', 'desc')
            ->get()
            ->map(function ($receipt) {
                $pdfPath = sprintf(
                    'receipts/store_%d/boleta_%d.pdf',
                    $receipt->store_id,
                    $receipt->number
                );

                return [
                    'receipt_id' => $receipt->id,
                    'receipt' => $receipt, // Incluir modelo completo para usar formatted_number
                    'number' => $receipt->number,
                    'formatted_number' => $receipt->formatted_number,
                    'order_id' => $receipt->order_id,
                    'total' => $receipt->total,
                    'currency' => $receipt->currency,
                    'issued_at' => $receipt->issued_at->toDateString(),
                    'pdf_exists' => Storage::disk('local')->exists($pdfPath),
                    'pdf_path' => $pdfPath,
                ];
            })
            ->toArray();
    }
}

