<?php

namespace App\Listeners;

use App\Events\ReceiptReadyForDelivery;
use App\Services\DeliverOrderReceiptService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class SendOrderReceiptToCustomer implements ShouldQueue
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
     * Envía la boleta al cliente cuando está lista para entregar.
     */
    public function handle(ReceiptReadyForDelivery $event): void
    {
        $receipt = $event->receipt->fresh(['store']);

        try {
            DeliverOrderReceiptService::deliver($receipt);
        } catch (\Exception $e) {
            Log::error('Error al entregar boleta al cliente', [
                'receipt_id' => $receipt->id,
                'error' => $e->getMessage(),
            ]);

            // Re-lanzar para que Laravel reintente
            throw $e;
        }
    }

    /**
     * Manejar fallo definitivo después de todos los reintentos.
     */
    public function failed(ReceiptReadyForDelivery $event, \Throwable $exception): void
    {
        $receipt = $event->receipt;

        Log::error('Entrega de boleta falló definitivamente', [
            'receipt_id' => $receipt->id,
            'error' => $exception->getMessage(),
            'attempts' => $this->tries,
        ]);

        // La auditoría ya se hace en DeliverOrderReceiptService
        // Solo logueamos aquí para tracking
    }
}

