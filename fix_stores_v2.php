<?php
use App\Models\User;
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$users = User::whereNotNull('store_id')->get();
echo 'Verificando ' . $users->count() . ' usuarios...\n';
foreach ($users as $user) {
    if (;user->stores()->where('store_id', $user->store_id)->exists()) {
        echo 'Corrigiendo: ' . $user->email . '\n';
        $user->stores()->attach($user->store_id);
    }
}
echo 'Listo.\n';

