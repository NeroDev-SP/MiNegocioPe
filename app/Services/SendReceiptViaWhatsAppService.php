<?php

namespace App\Services;

use App\Models\OrderReceipt;
use App\Exceptions\TooManyOperationsException;
use App\Services\LogActivityService;
use App\Services\RateLimiterService;
use App\Services\WhatsAppService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use RuntimeException;

class SendReceiptViaWhatsAppService
{
    /**
     * Envía la boleta por WhatsApp al cliente.
     * 
     * No adjunta PDF, solo envía link de descarga.
     * Compatible con Twilio, WhatsApp Cloud API, Gupshup, o mock (log).
     */
    public static function send(OrderReceipt $receipt): bool
    {
        $store = $receipt->store;
        
        // Rate limiting: máximo 50 WhatsApps / hora / tienda
        try {
            RateLimiterService::hit(
                store: $store,
                key: 'receipt.whatsapp',
                maxAttempts: 50,
                decaySeconds: 3600
            );
        } catch (TooManyOperationsException $e) {
            // Auditoría cuando se bloquea
            LogActivityService::log(
                store: $store,
                action: 'rate_limited_whatsapp',
                subject: $receipt,
                user: null,
                metadata: ['key' => 'receipt.whatsapp']
            );
            throw $e;
        }
        
        $customer = $receipt->customer_snapshot;
        $phone = $customer['phone'] ?? null;

        if (!$phone) {
            throw new RuntimeException('Cliente sin teléfono para WhatsApp.');
        }

        // Generar URL pública del PDF (o signed URL temporal)
        $pdfPath = sprintf(
            'receipts/store_%d/boleta_%d.pdf',
            $receipt->store_id,
            $receipt->number
        );

        if (!Storage::disk('local')->exists($pdfPath)) {
            throw new RuntimeException('PDF de la boleta no existe.');
        }

        // URL temporal firmada (válida por 24 horas)
        $pdfUrl = URL::temporarySignedRoute(
            'panel.receipts.download',
            now()->addHours(24),
            ['receipt' => $receipt->id]
        );

        // Mensaje base (puede personalizarse por store)
        $message = self::buildMessage($store, $receipt, $pdfUrl);

        try {
            // Enviar vía WhatsAppService (actualmente log, listo para integración real)
            WhatsAppService::send($phone, $message);

            Log::info('Boleta enviada por WhatsApp', [
                'receipt_id' => $receipt->id,
                'phone' => $phone,
                'store_id' => $store->id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Error al enviar boleta por WhatsApp', [
                'receipt_id' => $receipt->id,
                'phone' => $phone,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('Error al enviar por WhatsApp: ' . $e->getMessage());
        }
    }

    /**
     * Construye el mensaje de WhatsApp.
     */
    protected static function buildMessage($store, OrderReceipt $receipt, string $pdfUrl): string
    {
        $storeName = $store->business_name ?? $store->name;
        $receiptNumber = $receipt->formatted_number;
        $total = number_format($receipt->total, 2);

        return "Hola 👋\n\n" .
               "Tu compra en *{$storeName}* fue confirmada.\n\n" .
               "Aquí tienes tu boleta electrónica:\n" .
               "📄 {$receiptNumber}\n\n" .
               "Total: S/ {$total}\n\n" .
               "Descarga tu boleta:\n" .
               "{$pdfUrl}\n\n" .
               "Gracias por tu compra. 🙏";
    }
}

