<?php

namespace App\Listeners;

use App\Events\PaymentRejected;
use App\Mail\PaymentRejectedMail;
use App\Services\LogActivityService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendPaymentRejectedEmail implements ShouldQueue
{
    public function handle(PaymentRejected $event): void
    {
        $order = $event->payment->order;

        $email = $order->customer_email ?? null;

        if ($email) {
            Mail::to($email)->send(
                new PaymentRejectedMail($event->payment)
            );
        }

        LogActivityService::log(
            store: $event->payment->order->store,
            action: 'payment_rejected',
            subject: $event->payment,
            user: auth()->user()
        );
    }
}
