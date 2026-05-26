<?php

namespace App\Listeners;

use App\Events\PaymentRejected;
use App\Services\WhatsAppService;

class SendPaymentRejectedWhatsApp
{
    public function handle(PaymentRejected $event): void
    {
        $order = $event->payment->order;

        if (!$order->customer_phone) {
            return;
        }

        WhatsAppService::send(
            $order->customer_phone,
            "❌ Tu pago fue rechazado. Pedido #{$order->id}. Puedes reenviar el comprobante."
        );
    }
}
