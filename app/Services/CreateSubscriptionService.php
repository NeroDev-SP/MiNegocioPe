<?php

namespace App\Services;

use App\Models\Plan;
use App\Models\Store;
use App\Models\Subscription;

/**
 * Create Subscription Service (Legacy)
 * 
 * @deprecated Usar SubscriptionService::createWithPlan() en su lugar.
 * 
 * Este servicio se mantiene para compatibilidad pero redirige a SubscriptionService.
 */
class CreateSubscriptionService
{
    /**
     * Crea una suscripción para una tienda según un plan.
     * 
     * @deprecated Usar SubscriptionService::createWithPlan()
     */
    public static function create(Store $store, Plan $plan): Subscription
    {
        return SubscriptionService::createWithPlan($store, $plan);
    }
}
