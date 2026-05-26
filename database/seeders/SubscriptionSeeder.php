<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Store;
use App\Models\Plan;
use App\Models\Subscription;
use App\Services\SubscriptionService;
use Carbon\Carbon;

class SubscriptionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Idempotente: verifica si ya existe una suscripción activa antes de crear.
     */
    public function run(): void
    {
        $store = Store::where('slug', 'mi-negocio-demo')->firstOrFail();
        $plan = Plan::where('code', 'starter')->first();

        if (!$plan) {
            throw new \RuntimeException('Plan "starter" no encontrado. Ejecuta PlanSeeder primero.');
        }

        // Si ya existe una suscripción activa para esta tienda, no crear otra
        $existingSubscription = Subscription::where('store_id', $store->id)
            ->where('status', 'active') // <-- Cambiado de 'is_active' a 'status'
            ->first();

        if ($existingSubscription) {
            return; // Ya existe, no hacer nada
        }

        // Usar SubscriptionService para crear la suscripción correctamente
        // Con snapshot inmutable del plan en metadata.plan_snapshot
        SubscriptionService::createWithPlan(
            store: $store,
            plan: $plan,
            startsAt: Carbon::now()->subDays(7) // 7 días atrás para simular suscripción activa
        );
    }
}
