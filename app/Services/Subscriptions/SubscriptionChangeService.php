<?php

namespace App\Services\Subscriptions;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Store;
use App\Models\Subscription;
use App\Services\Billing\CreateSubscriptionInvoiceService;
use App\Services\LogActivityService;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

/**
 * Subscription Change Service
 * 
 * Gestiona upgrades (inmediatos) y downgrades (diferidos) de planes.
 * 
 * Reglas:
 * - Upgrade: aplica inmediatamente, reemplaza snapshot actual
 * - Downgrade: programa para siguiente ciclo, guarda en pending_metadata
 * - Snapshots nunca se mutan, solo se reemplazan
 */
class SubscriptionChangeService
{
    /**
     * Upgrade a un plan superior (aplicación inmediata).
     * 
     * Reemplaza el snapshot actual y resetea fechas del ciclo.
     * Los límites cambian inmediatamente.
     * 
     * @param Store $store Tienda
     * @param Plan $newPlan Nuevo plan
     * @return Subscription Suscripción actualizada
     * @throws RuntimeException Si no hay suscripción activa o el plan es el mismo
     */
    public static function upgrade(Store $store, Plan $newPlan): Subscription
    {
        return DB::transaction(function () use ($store, $newPlan) {
            $subscription = self::getActiveSubscription($store);
            
            // Validar que no sea el mismo plan
            $currentPlanCode = $subscription->metadata['plan_snapshot']['code'] ?? null;
            if ($currentPlanCode === $newPlan->code) {
                throw new RuntimeException("Ya estás en el plan {$newPlan->name}.");
            }

            // Guardar plan anterior para auditoría
            $oldPlanCode = $currentPlanCode;
            $oldPlanName = $subscription->metadata['plan_snapshot']['name'] ?? 'Unknown';

            // Generar nuevo snapshot desde el plan
            $newPlanSnapshot = self::generatePlanSnapshot($newPlan);

            // Actualizar suscripción
            $now = Carbon::now();
            $nextMonth = $now->copy()->addMonth();

            $subscription->update([
                'plan_id' => $newPlan->id,
                'price_snapshot' => $newPlan->price_monthly,
                'currency' => $newPlan->currency,
                'metadata' => [
                    'plan_snapshot' => $newPlanSnapshot,
                ],
                'limits_snapshot' => $newPlan->limits ?? [], // Compatibilidad
                'pending_metadata' => null, // Limpiar cualquier downgrade pendiente
                'starts_at' => $now,
                'ends_at' => $nextMonth,
                'renews_at' => $nextMonth,
                'status' => SubscriptionStatus::ACTIVE,
                'is_active' => true,
            ]);

            // Auditoría
            LogActivityService::log(
                store: $store,
                action: 'subscription_upgraded',
                subject: $subscription,
                user: null,
                metadata: [
                    'from' => $oldPlanCode,
                    'from_name' => $oldPlanName,
                    'to' => $newPlan->code,
                    'to_name' => $newPlan->name,
                    'price_monthly' => $newPlan->price_monthly,
                ]
            );

            // Generar invoice inmediata del nuevo plan (upgrade genera factura nueva)
            CreateSubscriptionInvoiceService::create($subscription->fresh());

            return $subscription->fresh();
        });
    }

    /**
     * Downgrade a un plan inferior (aplicación diferida).
     * 
     * Programa el downgrade para el siguiente ciclo de renovación.
     * Los límites actuales NO cambian hasta que se aplique el downgrade.
     * 
     * @param Store $store Tienda
     * @param Plan $newPlan Nuevo plan (menor)
     * @return Subscription Suscripción con downgrade programado
     * @throws RuntimeException Si no hay suscripción activa, plan igual, o ya hay downgrade pendiente
     */
    public static function downgrade(Store $store, Plan $newPlan): Subscription
    {
        return DB::transaction(function () use ($store, $newPlan) {
            $subscription = self::getActiveSubscription($store);
            
            // Validar que no sea el mismo plan
            $currentPlanCode = $subscription->metadata['plan_snapshot']['code'] ?? null;
            if ($currentPlanCode === $newPlan->code) {
                throw new RuntimeException("Ya estás en el plan {$newPlan->name}.");
            }

            // Validar que no haya downgrade pendiente
            if ($subscription->pending_metadata !== null) {
                throw new RuntimeException("Ya tienes un cambio de plan programado. Espera a que se aplique en tu próxima renovación.");
            }

            // Guardar plan actual para auditoría
            $currentPlanName = $subscription->metadata['plan_snapshot']['name'] ?? 'Unknown';

            // Generar snapshot del nuevo plan
            $newPlanSnapshot = self::generatePlanSnapshot($newPlan);

            // Guardar en pending_metadata (NO tocar metadata actual)
            $subscription->update([
                'pending_metadata' => [
                    'plan_snapshot' => $newPlanSnapshot,
                    'scheduled_for' => $subscription->renews_at?->toIso8601String(),
                ],
            ]);

            // Auditoría
            LogActivityService::log(
                store: $store,
                action: 'subscription_downgrade_scheduled',
                subject: $subscription,
                user: null,
                metadata: [
                    'from' => $currentPlanCode,
                    'from_name' => $currentPlanName,
                    'to' => $newPlan->code,
                    'to_name' => $newPlan->name,
                    'scheduled_for' => $subscription->renews_at?->toIso8601String(),
                ]
            );

            return $subscription->fresh();
        });
    }

    /**
     * Aplica un downgrade pendiente.
     * 
     * Solo se ejecuta cuando:
     * - pending_metadata existe
     * - now() >= renews_at
     * 
     * Mueve el snapshot pendiente a metadata actual y resetea el ciclo.
     * 
     * @param Subscription $subscription Suscripción con downgrade pendiente
     * @return Subscription Suscripción actualizada
     * @throws RuntimeException Si no hay downgrade pendiente o aún no es momento de aplicarlo
     */
    public static function applyPendingDowngrade(Subscription $subscription): Subscription
    {
        if ($subscription->pending_metadata === null) {
            throw new RuntimeException("No hay downgrade pendiente para esta suscripción.");
        }

        $now = Carbon::now();
        if ($subscription->renews_at === null || $now->lt($subscription->renews_at)) {
            throw new RuntimeException("El downgrade aún no está programado para aplicarse.");
        }

        return DB::transaction(function () use ($subscription, $now) {
            $store = $subscription->store;
            $pendingSnapshot = $subscription->pending_metadata['plan_snapshot'] ?? null;

            if ($pendingSnapshot === null) {
                throw new RuntimeException("El snapshot pendiente no es válido.");
            }

            // Guardar plan anterior para auditoría
            $oldPlanCode = $subscription->metadata['plan_snapshot']['code'] ?? null;
            $oldPlanName = $subscription->metadata['plan_snapshot']['name'] ?? 'Unknown';
            $newPlanCode = $pendingSnapshot['code'] ?? null;
            $newPlanName = $pendingSnapshot['name'] ?? 'Unknown';

            // Mover pending_metadata.plan_snapshot → metadata.plan_snapshot
            $nextMonth = $now->copy()->addMonth();

            $subscription->update([
                'metadata' => [
                    'plan_snapshot' => $pendingSnapshot,
                ],
                'limits_snapshot' => $pendingSnapshot['limits'] ?? [], // Compatibilidad
                'price_snapshot' => $pendingSnapshot['price_monthly'] ?? $subscription->price_snapshot,
                'pending_metadata' => null, // Limpiar
                'starts_at' => $now,
                'ends_at' => $nextMonth,
                'renews_at' => $nextMonth,
                'status' => SubscriptionStatus::ACTIVE,
                'is_active' => true,
            ]);

            // Actualizar plan_id si existe el plan en la BD
            $newPlan = \App\Models\Plan::where('code', $newPlanCode)->first();
            if ($newPlan) {
                $subscription->update(['plan_id' => $newPlan->id]);
            }

            // Auditoría
            LogActivityService::log(
                store: $store,
                action: 'subscription_downgrade_applied',
                subject: $subscription,
                user: null,
                metadata: [
                    'from' => $oldPlanCode,
                    'from_name' => $oldPlanName,
                    'to' => $newPlanCode,
                    'to_name' => $newPlanName,
                ]
            );

            // Generar invoice del nuevo ciclo (el downgrade ya se aplicó, facturar el nuevo plan)
            CreateSubscriptionInvoiceService::create($subscription->fresh());

            return $subscription->fresh();
        });
    }

    /**
     * Obtiene la suscripción activa de una tienda.
     * 
     * @param Store $store Tienda
     * @return Subscription Suscripción activa
     * @throws RuntimeException Si no hay suscripción activa
     */
    protected static function getActiveSubscription(Store $store): Subscription
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            throw new RuntimeException("La tienda no tiene una suscripción activa.");
        }

        if (!$subscription->is_active || $subscription->status !== SubscriptionStatus::ACTIVE) {
            throw new RuntimeException("La suscripción no está activa.");
        }

        return $subscription;
    }

    /**
     * Genera un snapshot inmutable desde un Plan.
     * 
     * @param Plan $plan Plan
     * @return array Snapshot del plan
     */
    protected static function generatePlanSnapshot(Plan $plan): array
    {
        return [
            'code' => $plan->code,
            'name' => $plan->name,
            'price_monthly' => $plan->price_monthly,
            'currency' => $plan->currency,
            'limits' => $plan->limits ?? [],
            'features' => $plan->features ?? [],
        ];
    }
}

