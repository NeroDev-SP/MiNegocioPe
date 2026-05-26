<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class StoreCartController extends Controller
{
    /**
     * Muestra el carrito de compras de la tienda actual.
     */
    public function index()
    {
        // Obtener la tienda actual resuelta por el middleware
        $store = currentStore();

        return view("store.cart", compact("store"));
    }
}
