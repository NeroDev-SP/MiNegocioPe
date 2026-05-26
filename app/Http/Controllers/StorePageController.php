<?php

namespace App\Http\Controllers;

use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class StorePageController extends Controller
{
    /**
     * Muestra el Libro de Reclamaciones.
     */
    public function claims()
    {
        // Obtener la tienda actual resuelta por el middleware
        $store = currentStore();
        return view("store.pages.claims", compact("store"));
    }

    /**
     * Muestra la página de checkout.
     */
    public function checkout(Store $store)
    {
        return view("store.checkout", compact("store"));
    }

    /**
     * Procesa el pedido de checkout.
     */
    public function processCheckout(Request $request, Store $store)
    {
        $validated = $request->validate([
            "name" => "required|string|max:255",
            "phone" => "required|string|max:20",
            "email" => "nullable|email|max:255",
            "address" => "nullable|string|max:500",
            "document_type" => "nullable|string|in:DNI,RUC",
            "document_number" => "nullable|string|max:20",
            "items" => "required|array|min:1",
            "items.*.id" => "required|exists:products,id",
            "items.*.qty" => "required|integer|min:1",
        ]);

        try {
            DB::beginTransaction();

            // Calcular total y preparar items
            $total = 0;
            $orderItems = [];

            foreach ($validated["items"] as $itemData) {
                $product = $store->products()->find($itemData["id"]);

                if (!$product) {
                    throw new \Exception(
                        "Producto no disponible: {$itemData["id"]}",
                    );
                }

                $price = $product->price; // Precio actual
                $subtotal = $price * $itemData["qty"];
                $total += $subtotal;

                $orderItems[] = [
                    "product_id" => $product->id,
                    "quantity" => $itemData["qty"],
                    "price" => $price,
                    "subtotal" => $subtotal,
                    "name" => $product->name, // Snapshot del nombre
                ];
            }

            // Crear Orden
            $order = $store->orders()->create([
                "customer_name" => $validated["name"],
                "customer_phone" => $validated["phone"],
                "customer_email" => $validated["email"] ?? null,
                "billing_address" => $validated["address"] ?? null,
                "document_type" => $validated["document_type"] ?? "DNI",
                "document_number" => $validated["document_number"] ?? null,
                "total" => $total,
                "subtotal" => $total, // Por simplificación MVP (sin impuestos separados aún)
                "tax" => 0,
                "status" => "pending",
                "payment_status" => "pending",
                "currency" => $store->currency ?? "PEN",
            ]);

            // Guardar Items (Asumiendo relación items() hasMany)
            // Si OrderItem model existe. Si no, guardar en json o tabla pivote.
            // Revisando modelos, asumiré tabla order_items estándar.
            foreach ($orderItems as $item) {
                $order->items()->create($item);
            }

            // Trigger eventos (Notificaciones, etc.)
            // event(new \App\Events\OrderCreated($order));

            DB::commit();

            return response()->json([
                "success" => true,
                "message" => "Pedido creado correctamente",
                "redirect_url" =>
                    route("store.home", $store->slug) .
                    "?order_success=" .
                    $order->id, // Simple feedback
            ]);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Checkout Error: " . $e->getMessage());

            return response()->json(
                [
                    "success" => false,
                    "message" =>
                        "Error al procesar el pedido. Intente nuevamente.",
                ],
                500,
            );
        }
    }

    /**
     * Muestra los Términos y Condiciones.
     */
    public function terms()
    {
        // Obtener la tienda actual resuelta por el middleware
        $store = currentStore();
        return view("store.pages.terms", compact("store"));
    }
}
