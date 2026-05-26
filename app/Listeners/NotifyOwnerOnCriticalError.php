<?php

namespace App\Listeners;

use App\Events\ReceiptReadyForDelivery;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class NotifyOwnerOnCriticalError implements ShouldQueue
{
    /**
     * Notifica al owner cuando hay errores críticos en la entrega.
     */
    public function handle(ReceiptReadyForDelivery $event): void
    {
        $receipt = $event->receipt->fresh(['store']);

        // Verificar si ambos canales fallaron (ya se registró en DeliverOrderReceiptService)
        // Este listener se ejecuta después, pero podemos verificar el estado
        $deliveryMeta = $receipt->delivery_metadata ?? [];
        $lastResults = $deliveryMeta['last_delivery_results'] ?? [];

        // Si ambos fallaron, notificar (pero solo una vez)
        if (($lastResults['whatsapp_failed'] ?? false) && ($lastResults['email_failed'] ?? false)) {
            // Buscar owner de la tienda
            $owner = $receipt->store->users()->where('role', 'owner')->first();

            if ($owner) {
                // Por ahora solo log, pero se puede extender a email interno
                Log::warning('Error crítico de entrega - Owner debe revisar', [
                    'receipt_id' => $receipt->id,
                    'store_id' => $receipt->store_id,
                    'owner_email' => $owner->email,
                ]);

                // TODO: Enviar email al owner si se configura
                // Mail::to($owner->email)->send(new CriticalErrorMail($receipt));
            }
        }
    }
}

