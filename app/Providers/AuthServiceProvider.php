<?php

namespace App\Providers;

use App\Models\Order;
use App\Models\OrderReceipt;
use App\Models\Payment;
use App\Models\PaymentProof;
use App\Policies\OrderPolicy;
use App\Policies\OrderReceiptPolicy;
use App\Policies\PaymentPolicy;
use App\Policies\PaymentProofPolicy;
use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        Order::class => OrderPolicy::class,
        Payment::class => PaymentPolicy::class,
        PaymentProof::class => PaymentProofPolicy::class,
        OrderReceipt::class => OrderReceiptPolicy::class,
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        //
    }
}

