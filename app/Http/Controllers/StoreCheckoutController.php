<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Order;
use App\Models\Product;
use App\Models\OrderItem;
use App\Services\OrderTicketService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class StoreCheckoutController extends Controller
{
    /**
     * Muestra el formulario de checkout.
     */
    public function create()
    {
        // Obtener la tienda actual resuelta por el middleware
        $store = currentStore();
        $categories = $store->categories()->get();
        return view("store.checkout", compact("store", "categories"));
    }

    /**
     * Procesa el pedido del checkout.
     */
    public function store(Request $request)
    {
        // Obtener la tienda actual resuelta por el middleware
        $store = currentStore();

        $validated = $request->validate([
            "customer_name" => "required|string|max:255",
            "customer_phone" => "required|string|max:20",
            "customer_email" => "nullable|email|max:255",
            "document_type" => "required|string|in:DNI,RUC,CE",
            "document_number" => "required|string|max:20",
            "cart_data" => "required|json", // Recibimos el carrito como JSON string
            "notes" => "nullable|string|max:1000",
        ]);

        $cartItems = json_decode($validated["cart_data"], true);

        if (empty($cartItems)) {
            return back()->withErrors(["cart" => "El carrito está vacío."]);
        }

        // --- ENFORCE PLAN LIMITS ---
        $plan = $store->plan;
        if ($plan && $plan->max_orders_per_month !== null) {
            $currentOrders = $store
                ->orders()
                ->whereMonth("created_at", now()->month)
                ->whereYear("created_at", now()->year)
                ->count();

            if ($currentOrders >= $plan->max_orders_per_month) {
                // Determine response type
                if ($request->wantsJson()) {
                    return response()->json(
                        [
                            "success" => false,
                            "message" =>
                                "La tienda ha alcanzado su límite de pedidos mensual. Por favor contacte al dueño.",
                        ],
                        422,
                    );
                }
                return back()->withErrors([
                    "error" =>
                        "La tienda ha alcanzado su límite de pedidos mensual. Por favor contacte al dueño.",
                ]);
            }
        }
        // ---------------------------

        DB::beginTransaction();

        try {
            // 1. Calcular Totales (Revalidando precios)
            $subtotal = 0;
            $taxTotal = 0;
            $total = 0;
            $orderItemsData = [];

            foreach ($cartItems as $item) {
                $product = $store
                    ->products()
                    ->where("id", $item["id"])
                    ->where("is_active", true)
                    ->first();

                if (!$product) {
                    continue;
                } // O lanzar error

                $quantity = (int) $item["qty"];
                $priceBase = $product->price; // El precio del producto ES el precio base

                // ✅ CORRECTO: El precio es base, el IGV se SUMA
                // Calculamos el impuesto usando la configuración de la tienda
                $itemSubtotal = $priceBase * $quantity;
                $itemTax = $store->calculateTax($itemSubtotal);
                $itemTotal = $itemSubtotal + $itemTax;

                $subtotal += $itemSubtotal;
                $taxTotal += $itemTax;
                $total += $itemTotal;

                $orderItemsData[] = [
                    "product_id" => $product->id,
                    "product_name" => $product->name,
                    "product_sku" => $product->sku,
                    "price" => $priceBase,
                    "quantity" => $quantity,
                    "subtotal" => $itemSubtotal,
                    "tax_amount" => $itemTax,
                    "total" => $itemTotal,
                    "tax_rate" => $store->getTaxRate(),
                    "currency" => $store->currency ?? "PEN",
                ];
            }

            $deliveryType = $request->input("delivery_type", "pickup");
            $deliveryAddress = $request->input("delivery_address");

            if ($deliveryType === "delivery" && empty($deliveryAddress)) {
                throw new \Exception(
                    "La dirección de envío es obligatoria para delivery.",
                );
            }

            $finalAddress =
                $deliveryType === "delivery"
                ? "[Delivery] " . $deliveryAddress
                : "[Recojo en Tienda]";

            // 2. Crear la Orden
            // Generar el siguiente número de pedido para esta tienda
            $orderNumber = Order::getNextOrderNumber($store->id);

            $order = Order::create([
                "store_id" => $store->id,
                "order_number" => $orderNumber, // Número visible por tienda (#1, #2, #3...)
                "customer_name" => $validated["customer_name"],
                "customer_phone" => $validated["customer_phone"],
                "customer_email" => $validated["customer_email"],
                "document_type" => $validated["document_type"],
                "document_number" => $validated["document_number"],
                "status" => \App\Enums\OrderStatus::PENDING,
                "payment_status" => \App\Enums\PaymentStatus::PENDING,
                "currency" => $store->currency ?? "PEN",
                "subtotal" => $subtotal,
                "tax" => $taxTotal,
                "tax_rate" => $store->getTaxRate(),
                "total" => $total,
                "billing_address" => $finalAddress,
                "notes" => $validated["notes"] ?? null,
                // Congelar razón de exoneración fiscal (inmutabilidad histórica)
                "tax_exempt_reason" => !$store->shouldChargeTax()
                    ? ($store->tax_region === 'selva' ? 'Región Selva - Exonerado de IGV' : 'Tienda exonerada de IGV')
                    : null,
            ]);

            // 3. Crear Items
            foreach ($orderItemsData as $data) {
                $order->items()->create($data);
            }

            // 4. ⚠️ CRÍTICO: Generar ticket PDF automáticamente
            $ticketData = OrderTicketService::generateTicket($order);

            DB::commit();

            if ($request->wantsJson()) {
                return response()->json([
                    "success" => true,
                    "redirect_url" => "/checkout/{$order->id}/success",
                    "ticket_data" => [
                        "download_url" => $ticketData["download_url"],
                        "filename" => $ticketData["filename"],
                    ],
                ]);
            }

            return redirect()
                ->route("store.checkout.success", [$order->id])
                ->with("ticket_data", $ticketData);
        } catch (\Exception $e) {
            DB::rollBack();

            if ($request->wantsJson()) {
                return response()->json(
                    [
                        "success" => false,
                        "message" =>
                            "Error al procesar el pedido: " . $e->getMessage(),
                    ],
                    422,
                );
            }

            return back()
                ->withInput()
                ->withErrors([
                    "error" =>
                        "Error al procesar el pedido: " . $e->getMessage(),
                ]);
        }
    }

    /**
     * Muestra la página de éxito después del checkout.
     */
    public function success(string $orderId)
    {
        // Intentar obtener la tienda del middleware primero
        $store = currentStore();

        // Si no hay tienda del middleware, buscar la orden y obtener la tienda de ahí
        if (!$store) {
            $order = Order::with('store')->findOrFail($orderId);
            $store = $order->store;
        } else {
            $order = $store->orders()->findOrFail($orderId);
        }

        // Obtener datos del ticket (desde session o regenerar si es necesario)
        $ticketData = session("ticket_data");
        if (!$ticketData && OrderTicketService::ticketExists($order)) {
            // Regenerar datos del ticket si no están en session pero el archivo existe
            $ticketData = [
                "download_url" => route("ticket.download", [
                    "order" => $order->id,
                ]),
                "filename" => "ticket_{$order->id}_{$order->created_at->format(
                    "Ymd_His",
                )}.pdf",
            ];
        }

        // Generar URL de WhatsApp con mensaje pre-llenado
        $whatsappUrl = WhatsAppService::generateOrderUrl($order);

        $categories = $store->categories()->get();

        return view(
            "store.success",
            compact("store", "order", "ticketData", "whatsappUrl", "categories"),
        );
    }
}
