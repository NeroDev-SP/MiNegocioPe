<?php

namespace App\Providers;

use App\Events\PaymentApproved;
use App\Events\PaymentRejected;
use App\Events\ReceiptCreated;
use App\Events\ReceiptReadyForDelivery;
use App\Listeners\CreateReceiptOnPaymentApproved;
use App\Listeners\SendOrderReceiptToCustomer;
use App\Listeners\SendPaymentApprovedEmail;
use App\Listeners\SendPaymentApprovedWhatsApp;
use App\Listeners\SendPaymentRejectedEmail;
use App\Listeners\SendPaymentRejectedWhatsApp;
use App\Listeners\SendReceiptOnPaymentApproved;
use App\Listeners\SendReceiptToSunat;
use Illuminate\Foundation\Support\Providers\EventServiceProvider as ServiceProvider;

class EventServiceProvider extends ServiceProvider
{
    /**
     * The event to listener mappings for the application.
     *
     * @var array<class-string, array<int, class-string>>
     */
    protected $listen = [
        PaymentApproved::class => [
            CreateReceiptOnPaymentApproved::class,
            SendReceiptOnPaymentApproved::class,
            SendPaymentApprovedEmail::class,
            SendPaymentApprovedWhatsApp::class,
        ],
        PaymentRejected::class => [
            SendPaymentRejectedEmail::class,
            SendPaymentRejectedWhatsApp::class,
        ],
        ReceiptCreated::class => [
            SendReceiptToSunat::class,
        ],
        ReceiptReadyForDelivery::class => [
            SendOrderReceiptToCustomer::class,
        ],
    ];

    /**
     * Register any events for your application.
     */
    public function boot(): void
    {
        //
    }

    /**
     * Determine if events and listeners should be automatically discovered.
     */
    public function shouldDiscoverEvents(): bool
    {
        return false;
    }
}

