<?php

namespace App\Policies;

use App\Models\PaymentProof;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PaymentProofPolicy
{
    public function approve(User $user, PaymentProof $proof): bool
    {
        return $user->store_id === $proof->payment->order->store_id
            && $user->role === 'owner';
    }

    public function reject(User $user, PaymentProof $proof): bool
    {
        return $this->approve($user, $proof);
    }
}
