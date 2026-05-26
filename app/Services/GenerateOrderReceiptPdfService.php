<?php

namespace App\Services;

use App\Models\OrderReceipt;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;

class GenerateOrderReceiptPdfService
{
    /**
     * Genera el PDF de una boleta y devuelve la ruta.
     */
    public static function generate(OrderReceipt $receipt): string
    {
        $data = [
            'receipt' => $receipt,
            'store' => $receipt->store,
            'order' => $receipt->order,
            'items' => $receipt->items_snapshot,
            'customer' => $receipt->customer_snapshot,
        ];

        $pdf = Pdf::loadView('pdf.order-receipt', $data);

        $path = sprintf(
            'receipts/store_%d/boleta_%d.pdf',
            $receipt->store_id,
            $receipt->number
        );

        Storage::disk('local')->put($path, $pdf->output());

        return $path;
    }
}
