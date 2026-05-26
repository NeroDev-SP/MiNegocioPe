<?php

namespace App\Listeners;

use App\Events\PaymentApproved;
use App\Services\CreateOrderReceiptService;
use Illuminate\Contracts\Queue\ShouldQueue;

class CreateReceiptOnPaymentApproved implements ShouldQueue
{
    public function handle(PaymentApproved $event): void
    {
        $payment = $event->payment;
        $order = $payment->order;

        CreateOrderReceiptService::create($order, $payment);
    }
}

