<?php

namespace App\Events;

use App\Models\OrderReceipt;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class ReceiptReadyForDelivery
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public OrderReceipt $receipt
    ) {}
}

