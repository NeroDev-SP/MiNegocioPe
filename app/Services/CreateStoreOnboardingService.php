<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class CreateStoreOnboardingService
{
    /**
     * Onboardea una tienda completa:
     * - Store
     * - Owner
     * - Subscription inicial
     */
    public static function execute(
        array $storeData,
        array $ownerData,
        Plan $plan
    ): array {
        return DB::transaction(function () use ($storeData, $ownerData, $plan) {

            // 1️⃣ Crear Store + Owner
            $store = CreateStoreWithOwnerService::create(
                $storeData,
                $ownerData
            );

            // 2️⃣ Obtener el owner desde la relación
            $owner = $store->users()->where('role', User::ROLE_OWNER)->firstOrFail();

            // 3️⃣ Crear Suscripción inicial
            $subscription = CreateSubscriptionService::create(
                $store,
                $plan
            );

            return [
                'store' => $store,
                'owner' => $owner,
                'subscription' => $subscription,
            ];
        });
    }
}

