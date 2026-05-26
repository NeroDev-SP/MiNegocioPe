<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Route::get('/debug-admin-login', function () {
    try {
        $result = Auth::guard('admin')->attempt([
            'email' => 'admin@minegocio.pe',
            'password' => 'password',
            'role' => 'admin' // Aseguramos que el attempt use los mismos criterios que el controller
        ]);

        return $result ? 'ENTRÓ' : 'NO ENTRÓ';
    } catch (\Exception $e) {
        return 'ERROR: ' . $e->getMessage();
    }
});
