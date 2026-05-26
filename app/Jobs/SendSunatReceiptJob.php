<?php

namespace App\Jobs;

use App\Models\OrderReceipt;
use App\Services\Sunat\SendSunatReceiptService;
use App\Services\Sunat\SignSunatXmlService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Log;

class SendSunatReceiptJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $receipt;

    /**
     * El número de intentos permitidos.
     */
    public $tries = 3;

    /**
     * El número de segundos a esperar antes de reintentar.
     */
    public $backoff = [60, 300, 600]; // 1m, 5m, 10m

    /**
     * Create a new job instance.
     */
    public function __construct(OrderReceipt $receipt)
    {
        $this->receipt = $receipt;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // 1. Recargar modelo
        $this->receipt->load('store', 'order');

        Log::info("Procesando envio SUNAT para recibo #{$this->receipt->number}");

        try {
            // 2. Generar y Firmar XML (Si no esta firmado aun, o regenerarlo)
            $xmlService = new \App\Services\Sunat\GenerateSunatXmlService();
            $xmlContent = $xmlService->generate($this->receipt);

            $signer = new mlService();
            $signedXml = $signer->sign($xmlContent, $this->receipt->store);

            // 3. Enviar a SUNAT (Nubefact)
            $result = SendSunatReceiptService::send($this->receipt, $signedXml);

            // 4. Actualizar estado
            $this->receipt->update([
                'sunat_status' => $result['status'], // 'accepted', 'pending'
                'sunat_ticket' => $result['ticket'],
                'sunat_xml_path' => $result['xml_path'],
                'sunat_response' => $result['response'],
            ]);

            Log::info("Envio SUNAT exitoso. Estado: {$result['status']}");

        } catch (\Exception $e) {
            Log::error("Fallo envio SUNAT para recibo #{$this->receipt->number}: " . $e->getMessage());

            // Marcar error en BD si es el ultimo intento
            if ($this->attempts() >= $this->tries) {
                $this->receipt->update(['sunat_error' => $e->getMessage()]);
            }

            throw $e; // Re-intentar
        }
    }
}
