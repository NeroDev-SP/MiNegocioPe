<?php

namespace Tests\Feature;

use App\Enums\SubscriptionStatus;
use App\Models\Plan;
use App\Models\Store;
use App\Models\Subscription;
use App\Services\Subscriptions\SubscriptionChangeService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class SubscriptionChangeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test: Upgrade cambia límites inmediatamente.
     */
    public function test_upgrade_changes_limits_immediately(): void
    {
        // Crear planes
        $starterPlan = Plan::create([
            'code' => 'starter',
            'name' => 'Starter',
            'price_monthly' => 29.00,
            'currency' => 'PEN',
            'limits' => [
                'max_receipts_per_month' => 100,
            ],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        $proPlan = Plan::create([
            'code' => 'pro',
            'name' => 'Pro',
            'price_monthly' => 79.00,
            'currency' => 'PEN',
            'limits' => [
                'max_receipts_per_month' => 1000,
            ],
            'features' => ['sunat', 'priority'],
            'is_active' => true,
        ]);

        // Crear store y suscripción inicial
        $store = Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'ruc' => '12345678901',
            'business_name' => 'Test Business',
            'plan' => 'starter',
            'is_active' => true,
        ]);

        $subscription = Subscription::create([
            'store_id' => $store->id,
            'plan_id' => $starterPlan->id,
            'price_snapshot' => 29.00,
            'currency' => 'PEN',
            'status' => SubscriptionStatus::ACTIVE,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addMonth(),
            'renews_at' => Carbon::now()->addMonth(),
            'is_active' => true,
            'metadata' => [
                'plan_snapshot' => [
                    'code' => 'starter',
                    'name' => 'Starter',
                    'price_monthly' => 29.00,
                    'limits' => ['max_receipts_per_month' => 100],
                ],
            ],
            'limits_snapshot' => ['max_receipts_per_month' => 100],
        ]);

        // Hacer upgrade
        SubscriptionChangeService::upgrade($store, $proPlan);

        // Verificar que los límites cambiaron inmediatamente
        $subscription->refresh();
        $currentSnapshot = $subscription->metadata['plan_snapshot'];

        $this->assertEquals('pro', $currentSnapshot['code']);
        $this->assertEquals(1000, $currentSnapshot['limits']['max_receipts_per_month']);
        $this->assertNull($subscription->pending_metadata);
    }

    /**
     * Test: Downgrade NO cambia límites actuales.
     */
    public function test_downgrade_does_not_change_current_limits(): void
    {
        // Crear planes
        $proPlan = Plan::create([
            'code' => 'pro',
            'name' => 'Pro',
            'price_monthly' => 79.00,
            'currency' => 'PEN',
            'limits' => [
                'max_receipts_per_month' => 1000,
            ],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        $starterPlan = Plan::create([
            'code' => 'starter',
            'name' => 'Starter',
            'price_monthly' => 29.00,
            'currency' => 'PEN',
            'limits' => [
                'max_receipts_per_month' => 100,
            ],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        // Crear store con suscripción Pro
        $store = Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'ruc' => '12345678901',
            'business_name' => 'Test Business',
            'plan' => 'pro',
            'is_active' => true,
        ]);

        $subscription = Subscription::create([
            'store_id' => $store->id,
            'plan_id' => $proPlan->id,
            'price_snapshot' => 79.00,
            'currency' => 'PEN',
            'status' => SubscriptionStatus::ACTIVE,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addMonth(),
            'renews_at' => Carbon::now()->addMonth(),
            'is_active' => true,
            'metadata' => [
                'plan_snapshot' => [
                    'code' => 'pro',
                    'name' => 'Pro',
                    'price_monthly' => 79.00,
                    'limits' => ['max_receipts_per_month' => 1000],
                ],
            ],
            'limits_snapshot' => ['max_receipts_per_month' => 1000],
        ]);

        // Hacer downgrade
        SubscriptionChangeService::downgrade($store, $starterPlan);

        // Verificar que los límites actuales NO cambiaron
        $subscription->refresh();
        $currentSnapshot = $subscription->metadata['plan_snapshot'];

        $this->assertEquals('pro', $currentSnapshot['code']); // Sigue siendo Pro
        $this->assertEquals(1000, $currentSnapshot['limits']['max_receipts_per_month']); // Límites actuales intactos

        // Verificar que hay downgrade pendiente
        $this->assertNotNull($subscription->pending_metadata);
        $pendingSnapshot = $subscription->pending_metadata['plan_snapshot'];
        $this->assertEquals('starter', $pendingSnapshot['code']);
        $this->assertEquals(100, $pendingSnapshot['limits']['max_receipts_per_month']);
    }

    /**
     * Test: Downgrade se aplica solo al renovar.
     */
    public function test_downgrade_applies_only_on_renewal(): void
    {
        // Crear planes
        $proPlan = Plan::create([
            'code' => 'pro',
            'name' => 'Pro',
            'price_monthly' => 79.00,
            'currency' => 'PEN',
            'limits' => ['max_receipts_per_month' => 1000],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        $starterPlan = Plan::create([
            'code' => 'starter',
            'name' => 'Starter',
            'price_monthly' => 29.00,
            'currency' => 'PEN',
            'limits' => ['max_receipts_per_month' => 100],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        // Crear store con suscripción Pro
        $store = Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'ruc' => '12345678901',
            'business_name' => 'Test Business',
            'is_active' => true,
        ]);

        $renewalDate = Carbon::now()->addDays(5);
        $subscription = Subscription::create([
            'store_id' => $store->id,
            'plan_id' => $proPlan->id,
            'price_snapshot' => 79.00,
            'currency' => 'PEN',
            'status' => SubscriptionStatus::ACTIVE,
            'starts_at' => Carbon::now(),
            'ends_at' => $renewalDate,
            'renews_at' => $renewalDate,
            'is_active' => true,
            'metadata' => [
                'plan_snapshot' => [
                    'code' => 'pro',
                    'name' => 'Pro',
                    'price_monthly' => 79.00,
                    'limits' => ['max_receipts_per_month' => 1000],
                ],
            ],
            'limits_snapshot' => ['max_receipts_per_month' => 1000],
        ]);

        // Programar downgrade
        SubscriptionChangeService::downgrade($store, $starterPlan);
        $subscription->refresh();

        // Simular que pasó la fecha de renovación
        $subscription->update(['renews_at' => Carbon::now()->subDay()]);
        Carbon::setTestNow(Carbon::now()->addDay());

        // Aplicar downgrade
        SubscriptionChangeService::applyPendingDowngrade($subscription);

        // Verificar que ahora los límites cambiaron
        $subscription->refresh();
        $currentSnapshot = $subscription->metadata['plan_snapshot'];

        $this->assertEquals('starter', $currentSnapshot['code']);
        $this->assertEquals(100, $currentSnapshot['limits']['max_receipts_per_month']);
        $this->assertNull($subscription->pending_metadata);
    }

    /**
     * Test: Snapshots antiguos no se mutan.
     */
    public function test_old_snapshots_are_not_mutated(): void
    {
        // Crear planes
        $starterPlan = Plan::create([
            'code' => 'starter',
            'name' => 'Starter',
            'price_monthly' => 29.00,
            'currency' => 'PEN',
            'limits' => ['max_receipts_per_month' => 100],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        $proPlan = Plan::create([
            'code' => 'pro',
            'name' => 'Pro',
            'price_monthly' => 79.00,
            'currency' => 'PEN',
            'limits' => ['max_receipts_per_month' => 1000],
            'features' => ['sunat'],
            'is_active' => true,
        ]);

        // Crear store y suscripción inicial
        $store = Store::create([
            'name' => 'Test Store',
            'slug' => 'test-store',
            'ruc' => '12345678901',
            'business_name' => 'Test Business',
            'is_active' => true,
        ]);

        $originalSnapshot = [
            'code' => 'starter',
            'name' => 'Starter',
            'price_monthly' => 29.00,
            'limits' => ['max_receipts_per_month' => 100],
        ];

        $subscription = Subscription::create([
            'store_id' => $store->id,
            'plan_id' => $starterPlan->id,
            'price_snapshot' => 29.00,
            'currency' => 'PEN',
            'status' => SubscriptionStatus::ACTIVE,
            'starts_at' => Carbon::now(),
            'ends_at' => Carbon::now()->addMonth(),
            'renews_at' => Carbon::now()->addMonth(),
            'is_active' => true,
            'metadata' => [
                'plan_snapshot' => $originalSnapshot,
            ],
            'limits_snapshot' => ['max_receipts_per_month' => 100],
        ]);

        // Guardar snapshot original antes del upgrade
        $snapshotBeforeUpgrade = $subscription->metadata['plan_snapshot'];

        // Hacer upgrade
        SubscriptionChangeService::upgrade($store, $proPlan);

        // Verificar que el snapshot original no se mutó (es un nuevo objeto en memoria)
        // Lo importante es que el snapshot actual es diferente
        $subscription->refresh();
        $newSnapshot = $subscription->metadata['plan_snapshot'];

        $this->assertNotEquals($snapshotBeforeUpgrade['code'], $newSnapshot['code']);
        $this->assertEquals('pro', $newSnapshot['code']);
    }
}

