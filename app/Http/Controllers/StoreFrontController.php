<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;

class StoreFrontController extends Controller
{
    /**
     * Muestra la página principal de una tienda pública.
     */
    public function index(Request $request)
    {
        // 1. Obtener la tienda actual resuelta por el middleware
        $store = requireCurrentStore();

        // 2. Obtener categorías (Mostrar todas para debug visual)
        $categories = $store
            ->categories()
            // ->whereHas("products", fn($q) => $q->where("is_active", true))
            ->get();

        // 3. Query base de productos
        $query = $store
            ->products()
            ->where("is_active", true)
            ->with([
                "images" => function ($query) {
                    $query->orderBy("position")->limit(2);
                },
            ]);

        // 4. Filtrar por Categoría
        if ($request->has("category")) {
            $query->whereHas("categories", function ($q) use ($request) {
                $q->where("categories.id", $request->category);
            });
        }

        $products = $query->simplePaginate(12);

        // 5. Retornar vista
        return view("store.home", compact("store", "products", "categories"));
    }

    /**
     * Muestra el detalle de un producto.
     */
    public function show(string $productId)
    {
        // 1. Obtener la tienda actual resuelta por el middleware
        $store = requireCurrentStore();

        // 2. Buscar producto (perteneciente a la tienda)
        $product = $store
            ->products()
            ->where("id", $productId)
            ->where("is_active", true)
            ->with([
                "images" => function ($query) {
                    $query->orderBy("position");
                },
            ])
            ->firstOrFail();

        // 3. Obtener categorías para el sidebar (Mostrar todas para evitar menú vacío)
        $categories = $store
            ->categories()
            // ->whereHas("products", fn($q) => $q->where("is_active", true)) // Comentado para mostrar estructura
            ->get();

        return view("store.product", compact("store", "product", "categories"));
    }
    /**
     * Muestra la página "Sobre Nosotros"
     */
    public function about()
    {
        $store = requireCurrentStore();

        // Verificar si el plan permite esta sección y si está publicada
        if ($store->plan && $store->plan->code === 'free') {
            abort(404);
        }

        $about = $store->about;

        if (!$about || !$about->is_published) {
            abort(404);
        }

        return view("store.about", compact("store", "about"));
    }
}
