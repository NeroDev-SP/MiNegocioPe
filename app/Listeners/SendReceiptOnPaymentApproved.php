<?php

namespace App\Listeners;

use App\Events\PaymentApproved;
use App\Events\ReceiptReadyForDelivery;
use App\Models\OrderReceipt;
use App\Services\GenerateOrderReceiptPdfService;
use App\Services\LogActivityService;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendReceiptOnPaymentApproved implements ShouldQueue
{
    public function handle(PaymentApproved $event): void
    {
        $receipt = OrderReceipt::where('order_id', $event->payment->order_id)->first();

        if (!$receipt) {
            return;
        }

        // Generar PDF si no existe
        $pdfPath = GenerateOrderReceiptPdfService::generate($receipt);

        // Registrar auditoría de generación
        LogActivityService::log(
            store: $receipt->store,
            action: 'order_receipt_generated',
            subject: $receipt,
            user: null
        );

        // Disparar evento para entrega al cliente (WhatsApp/Email)
        event(new ReceiptReadyForDelivery($receipt));
    }
}
