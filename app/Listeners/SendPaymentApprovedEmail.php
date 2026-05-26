<?php

namespace App\Listeners;

use App\Events\PaymentApproved;
use App\Mail\PaymentApprovedMail;
use App\Services\LogActivityService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Mail;

class SendPaymentApprovedEmail implements ShouldQueue
{
    public function handle(PaymentApproved $event): void
    {
        $order = $event->payment->order;

        $email = $order->customer_email ?? null;

        if ($email) {
            Mail::to($email)->send(
                new PaymentApprovedMail($event->payment)
            );
        }

        LogActivityService::log(
            store: $event->payment->order->store,
            action: 'payment_approved',
            subject: $event->payment,
            user: auth()->user()
        );
    }
}
