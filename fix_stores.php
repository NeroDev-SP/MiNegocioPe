<?php

use App\Models\User;

// Obtener todos los usuarios que tienen store_id pero no tienen la relación en pivot
$users = User::whereNotNull('store_id')->get();

echo 'Verificando ' . $users->count() . ' usuarios...\n';

foreach ($users as $user) {
    if (;user->stores()->where('store_id', $user->store_id)->exists()) {
        echo 'Corrigiendo usuario: ' . $user->email . '\n';
        $user->stores()->attach($user->store_id);
    }
}

echo 'Sincronizacion completada.\n';

