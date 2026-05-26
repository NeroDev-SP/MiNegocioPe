<?php

namespace App\Http\Controllers\Panel;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Services\OrderTicketService;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

/**
 * Order Controller for Panel
 *
 * Gestión completa de pedidos:
 * - Listado con filtros y búsqueda
 * - Detalle de pedido con acciones
 * - Cambio de estados (Workflow)
 * - Integración con WhatsApp y Tickets
 * - Respuestas optimizadas para Alpine.js
 */
class OrderController extends Controller
{
    /**
     * Muestra el listado de pedidos con filtros
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $store = $request->user()->store;
        $query = $store->orders();

        // Filtros
        if ($request->filled("status")) {
            $query->where("status", $request->status);
        }

        if ($request->filled("payment_status")) {
            $query->where("payment_status", $request->payment_status);
        }

        if ($request->filled("search")) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where("customer_name", "ILIKE", "%{$search}%")
                    ->orWhere("id", "like", "%{$search}%")
                    ->orWhere("customer_phone", "ILIKE", "%{$search}%");
            });
        }

        if ($request->filled("date_from")) {
            $query->whereDate("created_at", ">=", $request->date_from);
        }

        if ($request->filled("date_to")) {
            $query->whereDate("created_at", "<=", $request->date_to);
        }

        $orders = $query->latest()->paginate(15)->withQueryString();

        // Estadísticas rápidas para el header
        $stats = [
            "pending" => $store
                ->orders()
                ->where("status", OrderStatus::PENDING)
                ->count(),
            "today_count" => $store
                ->orders()
                ->whereDate("created_at", now())
                ->count(),
            "today_revenue" => $store
                ->orders()
                ->whereDate("created_at", now())
                ->where("payment_status", PaymentStatus::PAID)
                ->sum("total"),
        ];

        return view("panel.orders.index", compact("orders", "stats"));
    }

    /**
     * Muestra el detalle de un pedido
     *
     * @param Order $order
     * @return \Illuminate\View\View
     */
    public function show(Order $order)
    {
        $this->authorize("view", $order);

        $order->load(["items.product.images"]);

        // Generar URLs útiles
        $whatsappUrl = WhatsAppService::generateOrderUrl($order);
        $ticketExists = OrderTicketService::ticketExists($order);

        return view(
            "panel.orders.show",
            compact("order", "whatsappUrl", "ticketExists"),
        );
    }

    /**
     * Actualiza el estado del pedido (Workflow)
     *
     * @param Request $request
     * @param Order $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateStatus(Request $request, Order $order)
    {
        $this->authorize("update", $order);

        $request->validate([
            "status" =>
                "required|string|in:" .
                implode(",", array_column(OrderStatus::cases(), "value")),
        ]);

        $newStatus = OrderStatus::from($request->status);

        // Validar transiciones permitidas (opcional, por ahora flexible)
        // Ejemplo: No pasar de PENDING directo a DELIVERED sin procesar

        $order->update(["status" => $newStatus]);

        return response()->json([
            "success" => true,
            "message" => "Estado del pedido actualizado.",
            "new_status" => $newStatus->value,
            "new_status_label" => ucfirst($newStatus->value),
        ]);
    }

    /**
     * Actualiza el estado de pago
     *
     * @param Request $request
     * @param Order $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function updatePaymentStatus(Request $request, Order $order)
    {
        $this->authorize("update", $order);

        $request->validate([
            "payment_status" =>
                "required|string|in:" .
                implode(",", array_column(PaymentStatus::cases(), "value")),
        ]);

        $newStatus = PaymentStatus::from($request->payment_status);

        $order->update(["payment_status" => $newStatus]);

        return response()->json([
            "success" => true,
            "message" => "Estado de pago actualizado.",
            "new_status" => $newStatus->value,
            "new_status_label" => ucfirst($newStatus->value),
        ]);
    }

    /**
     * Genera un mensaje de WhatsApp personalizado para el pedido
     *
     * @param Request $request
     * @param Order $order
     * @return \Illuminate\Http\JsonResponse
     */
    public function generateWhatsAppLink(Request $request, Order $order)
    {
        $this->authorize("view", $order);

        $type = $request->input("type", "update"); // update, payment_reminder, shipping

        $message = match ($type) {
            "payment_reminder"
                => "Hola {$order->customer_name}, te escribimos de {$order->store->name} para recordarte que tu pedido #{$order->id} está pendiente de pago. Total: {$order->currency} " .
                number_format($order->total, 2),
            "shipping"
                => "¡Buenas noticias {$order->customer_name}! Tu pedido #{$order->id} ha sido enviado y está en camino.",
            "ready"
                => "Hola {$order->customer_name}, tu pedido #{$order->id} está listo para ser recogido en tienda.",
            "completed"
                => "¡Gracias por tu compra {$order->customer_name}! Tu pedido #{$order->id} ha sido completado.",
            default
                => "Hola {$order->customer_name}, te contactamos sobre tu pedido #{$order->id} en {$order->store->name}.",
        };

        $url = WhatsAppService::generateUrl($order->customer_phone, $message);

        return response()->json([
            "success" => true,
            "url" => $url,
            "message" => $message,
        ]);
    }
}
