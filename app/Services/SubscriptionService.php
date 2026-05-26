<?php

namespace App\Services;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Store;
use App\Models\Subscription;
use App\Services\LogActivityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Subscription Service
 * 
 * Gestiona la creación y modificación de suscripciones.
 * Genera snapshots inmutables del plan en metadata.plan_snapshot.
 */
class SubscriptionService
{
    /**
     * Crea una suscripción para una tienda con un plan.
     * 
     * Genera snapshot inmutable del plan en metadata.plan_snapshot.
     * Este snapshot es la fuente de verdad para límites y features.
     * 
     * @param Store $store Tienda
     * @param Plan $plan Plan a contratar
     * @param Carbon|null $startsAt Fecha de inicio (default: ahora)
     * @return Subscription Suscripción creada
     */
    public static function createWithPlan(
        Store $store,
        Plan $plan,
        ?Carbon $startsAt = null
    ): Subscription {
        $startsAt = $startsAt ?? Carbon::now();
        $endsAt = $startsAt->copy()->addMonth();

        return DB::transaction(function () use ($store, $plan, $startsAt, $endsAt) {
            // Generar snapshot inmutable del plan
            $planSnapshot = [
                'code' => $plan->code,
                'name' => $plan->name,
                'price_monthly' => $plan->price_monthly,
                'currency' => $plan->currency,
                'limits' => $plan->limits ?? [],
                'features' => $plan->features ?? [],
            ];

            $subscription = Subscription::create([
                'store_id' => $store->id,
                'plan_id' => $plan->id,
                'price_snapshot' => $plan->price_monthly,
                'currency' => $plan->currency,
                'status' => SubscriptionStatus::ACTIVE,
                'starts_at' => $startsAt,
                'ends_at' => $endsAt,
                'renews_at' => $endsAt,
                'is_active' => true,
                'metadata' => [
                    'plan_snapshot' => $planSnapshot,
                ],
                // Mantener limits_snapshot para compatibilidad (usar plan_snapshot.limits)
                'limits_snapshot' => $plan->limits ?? [],
            ]);

            // Auditoría
            LogActivityService::log(
                store: $store,
                action: 'subscription_created',
                subject: $subscription,
                user: null,
                metadata: [
                    'plan_code' => $plan->code,
                    'plan_name' => $plan->name,
                    'price_monthly' => $plan->price_monthly,
                ]
            );

            return $subscription;
        });
    }
}

