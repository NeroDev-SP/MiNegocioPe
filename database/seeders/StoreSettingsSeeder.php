<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\StoreSetting;
use Illuminate\Database\Seeder;

class StoreSettingsSeeder extends Seeder
{
    public function run(): void
    {
        $stores = Store::doesntHave('settings')->get();

        foreach ($stores as $store) {
            StoreSetting::create([
                'store_id' => $store->id,
                'hero_title' => 'Bienvenido a ' . $store->name,
                'hero_subtitle' => 'Encuentra los mejores productos aquí.',
                'show_categories' => true,
                'show_products' => true,
                'show_hero' => true,
            ]);
        }
    }
}
