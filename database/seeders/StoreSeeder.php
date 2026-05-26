<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Store;

class StoreSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Idempotente: puede ejecutarse múltiples veces sin errores.
     */
    public function run(): void
    {
        Store::updateOrCreate(
            ['slug' => 'mi-negocio-demo'],
            [
                'name' => 'Mi Negocio Demo',
                'ruc' => '20123456789',
                'business_name' => 'Mi Negocio Demo SAC',
                'email' => 'contacto@minegocio.pe',
                'phone' => '999888777',
                'currency' => 'PEN',
                'country' => 'PE',
                'timezone' => 'America/Lima',
                'plan' => 'free',
                'is_active' => true,
                'trial_ends_at' => now()->addDays(14),
            ]
        );
    }
}
