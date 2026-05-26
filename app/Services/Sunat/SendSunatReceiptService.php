<?php

namespace App\Services\Sunat;

use App\Models\OrderReceipt;
use App\Exceptions\TooManyOperationsException;
use App\Services\RateLimiterService;
use App\Services\Subscriptions\SubscriptionGuard;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use RuntimeException;

class SendSunatReceiptService
{
    /**
     * Envía un comprobante firmado a SUNAT vía Nubefact (OSE).
     * 
     * Arquitectura:
     * Tu Sistema → Nubefact → SUNAT → Nubefact → Tu Sistema (CDR)
     * 
     * Nubefact recibe XML firmado, lo reenvía a SUNAT y devuelve CDR.
     */
    public static function send(OrderReceipt $receipt, string $signedXml): array
    {
        $store = $receipt->store;

        // Verificar que la suscripción permita enviar a SUNAT (past_due o suspended bloquean)
        SubscriptionGuard::ensureCanSendComprobantes($store);

        // Verificar configuración básica
        if (!$store->ruc) {
            throw new RuntimeException('La tienda no tiene RUC configurado.');
        }

        // Configuración de Nubefact
        $apiToken = $store->sunat_ose_token ?? config('sunat.default_ose_token');
        $apiUrl = config('sunat.nubefact_api_url', 'https://api.nubefact.com/api/v1');

        if (!$apiToken) {
            throw new RuntimeException('Token de API Nubefact no configurado.');
        }

        // Rate limiting: máximo 20 envíos SUNAT / hora / tienda
        try {
            RateLimiterService::hit(
                store: $store,
                key: 'sunat.send',
                maxAttempts: 20,
                decaySeconds: 3600
            );
        } catch (TooManyOperationsException $e) {
            // Auditoría cuando se bloquea
            \App\Services\LogActivityService::log(
                store: $store,
                action: 'rate_limited_sunat',
                subject: $receipt,
                user: null,
                metadata: ['key' => 'sunat.send']
            );
            throw $e;
        }

        // Serie y número
        $series = $store->sunat_series ?? config('sunat.default_series', 'B001');
        $number = str_pad($receipt->number, 6, '0', STR_PAD_LEFT);

        try {
            // Enviar XML firmado a Nubefact
            // Nubefact espera el XML en base64 o como archivo
            $response = Http::withHeaders([
                'Authorization' => "Token token={$apiToken}",
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ])->post("{$apiUrl}/{$apiToken}", [
                'operacion' => 'generar_comprobante',
                'tipo_de_comprobante' => 2, // 2 = Boleta
                'serie' => $series,
                'numero' => (int) $receipt->number,
                'sunat_transaction' => 1, // 1 = Boleta electrónica
                'cliente_tipo_de_documento' => $receipt->customer_snapshot['document'] ? 1 : 0, // 1 = DNI, 0 = Sin doc
                'cliente_numero_de_documento' => $receipt->customer_snapshot['document'] ?? '00000000',
                'cliente_denominacion' => $receipt->customer_snapshot['name'] ?? 'Consumidor final',
                'fecha_de_emision' => $receipt->issued_at->format('Y-m-d'),
                'moneda' => $receipt->currency,
                'total_operacion_gravada' => (float) $receipt->subtotal,
                'total_igv' => (float) $receipt->tax,
                'total' => (float) $receipt->total,
                // XML firmado en base64
                'xml_firmado' => base64_encode($signedXml),
            ]);

            if (!$response->successful()) {
                $errorBody = $response->body();
                Log::error('Error al enviar a Nubefact', [
                    'receipt_id' => $receipt->id,
                    'status' => $response->status(),
                    'response' => $errorBody,
                ]);

                throw new RuntimeException('Error al enviar a Nubefact: ' . $errorBody);
            }

            $responseData = $response->json();

            // Guardar XML enviado
            $xmlPath = sprintf(
                'sunat/receipts/store_%d/boleta_%d.xml',
                $receipt->store_id,
                $receipt->number
            );
            Storage::disk('local')->put($xmlPath, $signedXml);

            // Nubefact puede devolver respuesta inmediata o ticket
            $ticket = $responseData['ticket'] ?? $responseData['numero_ticket'] ?? null;
            $aceptadaPorSunat = $responseData['aceptada_por_sunat'] ?? false;
            $enlaces = $responseData['enlaces'] ?? [];

            Log::info('Comprobante enviado a Nubefact', [
                'receipt_id' => $receipt->id,
                'ticket' => $ticket,
                'aceptada_por_sunat' => $aceptadaPorSunat,
            ]);

            return [
                'ticket' => $ticket,
                'status' => $aceptadaPorSunat ? 'accepted' : 'pending',
                'response' => $responseData,
                'xml_path' => $xmlPath,
                'cdr_hash' => $responseData['codigo_hash'] ?? null,
                'cdr_xml_link' => $enlaces['xml'] ?? null,
                'cdr_pdf_link' => $enlaces['pdf'] ?? null,
            ];
        } catch (\Exception $e) {
            Log::error('Error al enviar a Nubefact', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);
            
            throw new RuntimeException('Error al enviar a Nubefact: ' . $e->getMessage());
        }
    }
}

