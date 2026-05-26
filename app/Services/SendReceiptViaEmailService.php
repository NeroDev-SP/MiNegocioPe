<?php

namespace App\Services;

use App\Models\OrderReceipt;
use App\Exceptions\TooManyOperationsException;
use App\Mail\OrderReceiptMail;
use App\Services\LogActivityService;
use App\Services\RateLimiterService;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use RuntimeException;

class SendReceiptViaEmailService
{
    /**
     * Envía la boleta por Email al cliente.
     * 
     * Adjunta PDF directamente.
     */
    public static function send(OrderReceipt $receipt): bool
    {
        $store = $receipt->store;
        
        // Rate limiting: máximo 100 emails / hora / tienda
        try {
            RateLimiterService::hit(
                store: $store,
                key: 'receipt.email',
                maxAttempts: 100,
                decaySeconds: 3600
            );
        } catch (TooManyOperationsException $e) {
            // Auditoría cuando se bloquea
            LogActivityService::log(
                store: $store,
                action: 'rate_limited_email',
                subject: $receipt,
                user: null,
                metadata: ['key' => 'receipt.email']
            );
            throw $e;
        }
        
        $customer = $receipt->customer_snapshot;
        $email = $customer['email'] ?? null;

        if (!$email) {
            throw new RuntimeException('Cliente sin email.');
        }

        try {
            Mail::to($email)->send(new OrderReceiptMail($receipt));

            Log::info('Boleta enviada por Email', [
                'receipt_id' => $receipt->id,
                'email' => $email,
                'store_id' => $receipt->store_id,
            ]);

            return true;
        } catch (\Exception $e) {
            Log::error('Error al enviar boleta por Email', [
                'receipt_id' => $receipt->id,
                'email' => $email,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('Error al enviar por Email: ' . $e->getMessage());
        }
    }
}

