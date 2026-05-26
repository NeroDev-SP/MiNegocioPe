<?php

namespace App\Listeners;

use App\Events\ReceiptCreated;
use App\Models\OrderReceipt;
use App\Services\LogActivityService;
use App\Services\Sunat\GenerateSunatXmlService;
use App\Services\Sunat\SendSunatReceiptService;
use App\Services\Sunat\SignSunatXmlService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SendReceiptToSunat implements ShouldQueue
{
    /**
     * Número de reintentos antes de fallar.
     */
    public $tries = 3;

    /**
     * Tiempo de espera entre reintentos (segundos).
     */
    public $backoff = [60, 300, 900]; // 1 min, 5 min, 15 min

    /**
     * Envía la boleta a SUNAT después de ser creada.
     */
    public function handle(ReceiptCreated $event): void
    {
        $receipt = $event->receipt->fresh(['store', 'order']);
        
        // Validación de store (doble seguridad)
        $storeId = $receipt->store_id;
        $receipt = OrderReceipt::forStore($storeId)->findOrFail($receipt->id);

        // Solo enviar si el store tiene configuración SUNAT
        if (!$receipt->store->ruc) {
            Log::info('Boleta no enviada a SUNAT: tienda sin RUC', ['receipt_id' => $receipt->id]);
            return;
        }

        // Rate limiting: máximo 30 envíos SUNAT por hora por tienda
        // Se aplica en SendSunatReceiptService, aquí no hace falta duplicar

        try {
            // 1. Generar XML UBL
            $xml = GenerateSunatXmlService::generate($receipt);

            // 2. Firmar XML
            $signedXml = SignSunatXmlService::sign($xml, $receipt->store);

            // 3. Enviar a SUNAT
            $result = SendSunatReceiptService::send($receipt, $signedXml);

            // 4. Actualizar estado en BD
            DB::transaction(function () use ($receipt, $result) {
                // Si Nubefact devuelve respuesta inmediata (aceptada/rechazada), procesarla
                if (isset($result['status']) && $result['status'] === 'accepted') {
                    // Procesar CDR inmediato
                    \App\Services\Sunat\ProcessSunatCdrService::process($receipt, [
                        'aceptada_por_sunat' => true,
                        'codigo_hash' => $result['cdr_hash'] ?? null,
                        'sunat_description' => 'Comprobante aceptado por SUNAT',
                        'enlaces' => [
                            'xml' => $result['cdr_xml_link'] ?? null,
                            'pdf' => $result['cdr_pdf_link'] ?? null,
                        ],
                    ]);
                } else {
                    // Estado "sent" si solo tenemos ticket (esperando respuesta)
                    $receipt->update([
                        'sunat_status' => 'sent',
                        'sunat_ticket' => $result['ticket'] ?? null,
                        'sunat_response' => $result['response'] ?? null,
                        'sunat_xml_path' => $result['xml_path'] ?? null,
                    ]);

                    // Auditoría
                    LogActivityService::log(
                        store: $receipt->store,
                        action: 'sunat_receipt_sent',
                        subject: $receipt,
                        user: null,
                        metadata: ['ticket' => $result['ticket'] ?? null]
                    );
                }
            });
        } catch (\Exception $e) {
            Log::error('Error al enviar boleta a SUNAT', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);

            // Actualizar estado como fallido
            DB::transaction(function () use ($receipt, $e) {
                $receipt->update([
                    'sunat_status' => 'rejected',
                    'sunat_error' => $e->getMessage(),
                ]);

                LogActivityService::log(
                    store: $receipt->store,
                    action: 'sunat_receipt_failed',
                    subject: $receipt,
                    user: null,
                    metadata: ['error' => $e->getMessage()]
                );
            });

            // Re-lanzar para que Laravel reintente
            throw $e;
        }
    }

    /**
     * Manejar fallo definitivo después de todos los reintentos.
     */
    public function failed(ReceiptCreated $event, \Throwable $exception): void
    {
        $receipt = $event->receipt;

        DB::transaction(function () use ($receipt, $exception) {
            $receipt->update([
                'sunat_status' => 'rejected',
                'sunat_error' => 'Falló después de ' . $this->tries . ' intentos: ' . $exception->getMessage(),
            ]);

            LogActivityService::log(
                store: $receipt->store,
                action: 'sunat_receipt_failed_permanently',
                subject: $receipt,
                user: null,
                metadata: ['error' => $exception->getMessage()]
            );
        });
    }
}

