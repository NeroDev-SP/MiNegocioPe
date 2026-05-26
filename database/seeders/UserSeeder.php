<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Store;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * 
     * Idempotente: puede ejecutarse múltiples veces sin errores.
     */
    public function run(): void
    {
        // 1. Crear Admin de Plataforma (Independiente de tiendas)
        // 1. Crear Admin de Plataforma (Independiente de tiendas)
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name' => 'Super Admin',
                'password' => Hash::make('admin123'),
                'role' => User::ROLE_ADMIN,
                'store_id' => null,
            ]
        );

        // Custom Developer User
        User::firstOrCreate(
            ['email' => 'josesandovalpisco@gmail.com'],
            [
                'name' => 'Jose Sandoval',
                'password' => Hash::make('adminjose4321'),
                'role' => User::ROLE_ADMIN,
                'store_id' => null,
            ]
        );

        // 2. Intentar asignar Owner a la tienda demo (si existe)
        $store = Store::where('slug', 'mi-negocio-demo')->first();

        if ($store) {
            User::updateOrCreate(
                ['email' => 'owner@minegocio.pe'],
                [
                    'name' => 'Owner Demo',
                    'password' => Hash::make('password'),
                    'store_id' => $store->id,
                    'role' => User::ROLE_OWNER,
                ]
            );

            // Asegurar que también esté en la tabla pivote (para consistencia con el AdminUsersController)
            $user = User::where('email', 'owner@minegocio.pe')->first();
            if (!$user->stores()->where('store_id', $store->id)->exists()) {
                $user->stores()->attach($store->id);
            }
        }
    }
}
