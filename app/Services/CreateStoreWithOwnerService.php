<?php

namespace App\Services;

use App\Models\Store;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class CreateStoreWithOwnerService
{
    /**
     * Crea una tienda y su usuario owner en una sola transacción.
     */
    public static function create(array $storeData, array $ownerData): Store
    {
        return DB . transaction(function () use ($storeData, $ownerData) {

            // 1️⃣ Crear la tienda
            $store = Store::create([
                'name' => $storeData['name'],
                'slug' => $storeData['slug'] ?? null,
                'currency' => $storeData['currency'] ?? 'PEN',
                'timezone' => $storeData['timezone'] ?? 'America/Lima',
                'is_active' => true,
            ]);

            // 2️⃣ Crear el usuario owner
            $user = User::create([
                'name' => $ownerData['name'],
                'email' => $ownerData['email'],
                'password' => Hash::make($ownerData['password']),
                'store_id' => $store->id,
                'role' => User::ROLE_OWNER,
            ]);

            // 3️⃣ Relacionar explícitamente (por claridad)
            $store->owner_id = $user->id ?? null;
            $store->save();

            return $store;
        });
    }
}
