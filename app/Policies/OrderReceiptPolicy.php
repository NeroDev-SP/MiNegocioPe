<?php

namespace App\Policies;

use App\Models\OrderReceipt;
use App\Models\User;

class OrderReceiptPolicy
{
    public function view(User $user, OrderReceipt $receipt): bool
    {
        return $user->store_id === $receipt->store_id;
    }

    public function resend(User $user, OrderReceipt $receipt): bool
    {
        return $user->store_id === $receipt->store_id && $user->role === 'owner';
    }

    public function retry(User $user, OrderReceipt $receipt): bool
    {
        return $user->store_id === $receipt->store_id && $user->role === 'owner';
    }
}

