<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Plan;

class PlanSeeder extends Seeder
{
    public function run(): void
    {
        $plans = [
            [
                'name' => 'Free',
                'code' => 'free',
                'price_monthly' => 19.99, // Precio después del primer mes gratis
                'max_products' => 25,
                'max_categories' => 3,
                'max_orders_per_month' => 100, // límite justo para empezar
                'features' => [
                    'support' => false,
                    'analytics' => false,
                    'first_month_free' => true,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Starter',
                'code' => 'starter',
                'price_monthly' => 45.00,
                'max_products' => 100,
                'max_categories' => 15,
                'max_orders_per_month' => 500, // límite razonable para pequeños emprendedores
                'features' => [
                    'support' => true,
                    'analytics' => true,
                    'basic_reports' => true,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Pro',
                'code' => 'pro',
                'price_monthly' => 100.00,
                'max_products' => 1000, // ilimitado
                'max_categories' => 150, // ilimitado
                'max_orders_per_month' => 1000, // ilimitadas no, solo 1000
                'features' => [
                    'support' => true,
                    'analytics' => true,
                    'abandoned_cart' => true,
                    'multi_channel' => true,
                ],
                'is_active' => true,
            ],
            [
                'name' => 'Premium',
                'code' => 'premium',
                'price_monthly' => 250.00,
                'max_products' => null,
                'max_categories' => null,
                'max_orders_per_month' => null, // ilimitadas, aqui si vale la pena ilimitado por el precio
                'features' => [
                    'support' => true,
                    'analytics' => true,
                    'priority_support' => true,
                    'automation' => true,
                    'custom_domain' => true,
                    'multi_channel' => true,
                ],
                'is_active' => true,
            ],
        ];

        foreach ($plans as $plan) {
            Plan::updateOrCreate(
                ['code' => $plan['code']],
                $plan
            );
        }

        $this->command->info('✅ Planes creados o actualizados correctamente.');
    }
}
