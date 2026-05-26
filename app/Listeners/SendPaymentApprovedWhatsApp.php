<?php

namespace App\Listeners;

use App\Events\PaymentApproved;
use App\Services\WhatsAppService;

class SendPaymentApprovedWhatsApp
{
    public function handle(PaymentApproved $event): void
    {
        $order = $event->payment->order;

        if (!$order->customer_phone) {
            return;
        }

        WhatsAppService::send(
            $order->customer_phone,
            "✅ Tu pago fue aprobado. Pedido #{$order->id}. Gracias por comprar en MiNegocioPe."
        );
    }
}
