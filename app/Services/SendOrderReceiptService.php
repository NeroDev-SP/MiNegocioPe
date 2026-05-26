<?php

namespace App\Services;

use App\Models\OrderReceipt;
use Illuminate\Support\Facades\Log;

class SendOrderReceiptService
{
    /**
     * Envía la boleta por los canales disponibles.
     */
    public static function send(OrderReceipt $receipt, string $pdfPath): void
    {
        // WhatsApp (log por ahora)
        if ($receipt->customer_snapshot['phone'] ?? null) {
            Log::info('WhatsApp receipt sent', [
                'receipt_id' => $receipt->id,
                'phone' => $receipt->customer_snapshot['phone'],
                'path' => $pdfPath,
            ]);
        }

        // Email (opcional)
        if ($receipt->customer_snapshot['email'] ?? null) {
            Log::info('Email receipt sent', [
                'receipt_id' => $receipt->id,
                'email' => $receipt->customer_snapshot['email'],
            ]);
        }
    }
}
