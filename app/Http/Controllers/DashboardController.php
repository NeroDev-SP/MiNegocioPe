<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\Order;
use App\Models\Product;
use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Services\WhatsAppService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Dashboard Controller para Panel de Vendedor
 *
 * Proporciona métricas y datos esenciales para el dashboard del vendedor:
 * - Métricas del día y mes actual
 * - Pedidos recientes y pendientes
 * - Productos más vendidos
 * - Límites del plan actual
 * - Alertas y notificaciones importantes
 */
class DashboardController extends Controller
{
    /**
     * Muestra el dashboard principal del vendedor
     *
     * @param Request $request
     * @return \Illuminate\View\View
     */
    public function index(Request $request)
    {
        $user = $request->user();
        $store = $user->store;

        if (!$store) {
            abort(403, "Usuario sin tienda asociada.");
        }

        // Obtener métricas principales
        $metrics = $this->getDashboardMetrics($store);

        // Obtener pedidos recientes
        $recentOrders = $this->getRecentOrders($store);

        // Obtener productos más vendidos
        $topProducts = $this->getTopProducts($store);

        // Verificar límites del plan
        $planLimits = $this->getPlanLimitsStatus($store);

        // Obtener alertas importantes
        $alerts = $this->getImportantAlerts($store);

        return view(
            "panel.dashboard",
            compact(
                "store",
                "metrics",
                "recentOrders",
                "topProducts",
                "planLimits",
                "alerts",
            ),
        );
    }

    /**
     * Obtiene las métricas principales del dashboard
     *
     * @param Store $store
     * @return array
     */
    private function getDashboardMetrics(Store $store): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        // Métricas del día
        $todayOrders = $store
            ->orders()
            ->whereDate("created_at", $today)
            ->count();

        $todaySales = $store
            ->orders()
            ->whereDate("created_at", $today)
            ->where("payment_status", PaymentStatus::PAID)
            ->sum("total");

        $pendingOrders = $store
            ->orders()
            ->where("status", OrderStatus::PENDING)
            ->count();

        $deliveredToday = $store
            ->orders()
            ->whereDate("updated_at", $today)
            ->where("status", OrderStatus::DELIVERED)
            ->count();

        // Métricas del mes
        $monthOrders = $store
            ->orders()
            ->where("created_at", ">=", $thisMonth)
            ->count();

        $monthSales = $store
            ->orders()
            ->where("created_at", ">=", $thisMonth)
            ->where("payment_status", PaymentStatus::PAID)
            ->sum("total");

        // Comparación con el mes anterior
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        $lastMonthSales = $store
            ->orders()
            ->whereBetween("created_at", [$lastMonth, $lastMonthEnd])
            ->where("payment_status", PaymentStatus::PAID)
            ->sum("total");

        $salesGrowth =
            $lastMonthSales > 0
                ? (($monthSales - $lastMonthSales) / $lastMonthSales) * 100
                : ($monthSales > 0
                    ? 100
                    : 0);

        return [
            "today" => [
                "orders" => $todayOrders,
                "sales" => $todaySales,
                "pending_orders" => $pendingOrders,
                "delivered" => $deliveredToday,
            ],
            "month" => [
                "orders" => $monthOrders,
                "sales" => $monthSales,
                "sales_growth" => round($salesGrowth, 1),
            ],
            "currency" => $store->currency ?? "PEN",
        ];
    }

    /**
     * Obtiene los pedidos más recientes
     *
     * @param Store $store
     * @param int $limit
     * @return \Illuminate\Database\Eloquent\Collection
     */
    private function getRecentOrders(Store $store, int $limit = 10)
    {
        return $store
            ->orders()
            ->with(["items.product"])
            ->orderBy("created_at", "desc")
            ->limit($limit)
            ->get()
            ->map(function ($order) use ($store) {
                // Agregar URL de WhatsApp para cada pedido
                $order->whatsapp_url = WhatsAppService::generateOrderUrl(
                    $order,
                );

                // Determinar si se puede cambiar estado
                $order->can_mark_paid =
                    $order->payment_status === PaymentStatus::PENDING;
                $order->can_mark_delivered =
                    $order->payment_status === PaymentStatus::PAID &&
                    $order->status !== OrderStatus::DELIVERED;

                return $order;
            });
    }

    /**
     * Obtiene los productos más vendidos
     *
     * @param Store $store
     * @param int $limit
     * @return array
     */
    private function getTopProducts(Store $store, int $limit = 5): array
    {
        $topProducts = DB::table("order_items")
            ->join("orders", "order_items.order_id", "=", "orders.id")
            ->join("products", "order_items.product_id", "=", "products.id")
            ->where("orders.store_id", $store->id)
            ->where("orders.payment_status", PaymentStatus::PAID->value)
            ->where("orders.created_at", ">=", Carbon::now()->startOfMonth())
            ->select(
                "products.id",
                "products.name",
                "products.price",
                DB::raw("SUM(order_items.quantity) as total_sold"),
                DB::raw(
                    "SUM(order_items.subtotal + order_items.tax_amount) as total_revenue",
                ),
            )
            ->groupBy("products.id", "products.name", "products.price")
            ->orderBy("total_sold", "desc")
            ->limit($limit)
            ->get()
            ->toArray();

        return $topProducts;
    }

    /**
     * Verifica el estado de los límites del plan actual
     *
     * @param Store $store
     * @return array
     */
    private function getPlanLimitsStatus(Store $store): array
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            return [
                "has_plan" => false,
                "warnings" => ["No tienes un plan activo"],
            ];
        }

        $planSnapshot = $subscription->getPlanSnapshot();
        $limits = $planSnapshot["limits"] ?? [];

        // Uso actual
        $currentUsage = [
            "products" => $store->products()->count(),
            "categories" => $store->categories()->count(),
            "orders_this_month" => $store
                ->orders()
                ->whereMonth("created_at", Carbon::now()->month)
                ->whereYear("created_at", Carbon::now()->year)
                ->count(),
        ];

        $status = [];
        $warnings = [];

        // Verificar límites
        foreach ($limits as $resource => $limit) {
            if ($limit === null) {
                $status[$resource] = [
                    "current" => $currentUsage[$resource] ?? 0,
                    "limit" => "Ilimitado",
                    "percentage" => 0,
                    "status" => "unlimited",
                ];
                continue;
            }

            $current = $currentUsage[$resource] ?? 0;
            $percentage = $limit > 0 ? ($current / $limit) * 100 : 0;

            $resourceStatus = "ok";
            if ($percentage >= 100) {
                $resourceStatus = "exceeded";
                $warnings[] =
                    "Has alcanzado el límite de " .
                    $this->getResourceLabel($resource);
            } elseif ($percentage >= 90) {
                $resourceStatus = "warning";
                $warnings[] =
                    "Estás cerca del límite de " .
                    $this->getResourceLabel($resource);
            } elseif ($percentage >= 80) {
                $resourceStatus = "caution";
            }

            $status[$resource] = [
                "current" => $current,
                "limit" => $limit,
                "percentage" => round($percentage, 1),
                "status" => $resourceStatus,
            ];
        }

        return [
            "has_plan" => true,
            "plan_name" => $planSnapshot["name"] ?? "Plan Actual",
            "status" => $status,
            "warnings" => $warnings,
        ];
    }

    /**
     * Obtiene alertas importantes para mostrar en el dashboard
     *
     * @param Store $store
     * @return array
     */
    private function getImportantAlerts(Store $store): array
    {
        $alerts = [];

        // Verificar si la tienda está completa
        if (!$store->whatsapp && !$store->phone) {
            $alerts[] = [
                "type" => "warning",
                "title" => "Información de contacto incompleta",
                "message" =>
                    "Agrega tu número de WhatsApp para que los clientes puedan contactarte.",
                "action" => [
                    "text" => "Configurar",
                    "url" => route("panel.settings.edit"),
                ],
            ];
        }

        // Verificar si hay pedidos pendientes antiguos
        $oldPendingOrders = $store
            ->orders()
            ->where("status", OrderStatus::PENDING)
            ->where("created_at", "<", Carbon::now()->subDays(3))
            ->count();

        if ($oldPendingOrders > 0) {
            $alerts[] = [
                "type" => "info",
                "title" => "Pedidos pendientes antiguos",
                "message" => "Tienes {$oldPendingOrders} pedidos pendientes (con más de 3 días de antigüedad) sin procesar.",
                "action" => [
                    "text" => "Ver pedidos",
                    "url" => route("panel.orders.index", [
                        "status" => "pending",
                    ]),
                ],
            ];
        }

        // Verificar productos sin imágenes
        $productsWithoutImages = $store
            ->products()
            ->where("is_active", true)
            ->doesntHave("images")
            ->count();

        if ($productsWithoutImages > 0) {
            $alerts[] = [
                "type" => "tip",
                "title" => "Productos sin imágenes",
                "message" => "{$productsWithoutImages} productos activos no tienen imágenes. Los productos con fotos venden más.",
                "action" => [
                    "text" => "Ver productos",
                    "url" => route("panel.products.index"),
                ],
            ];
        }

        return $alerts;
    }

    /**
     * Obtiene el label legible para un recurso
     *
     * @param string $resource
     * @return string
     */
    private function getResourceLabel(string $resource): string
    {
        return match ($resource) {
            "max_products" => "productos",
            "max_categories" => "categorías",
            "max_orders_per_month" => "pedidos mensuales",
            default => $resource,
        };
    }

    /**
     * API endpoint para obtener métricas actualizadas (AJAX)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMetrics(Request $request)
    {
        $store = $request->user()->store;

        if (!$store) {
            return response()->json(["error" => "Store not found"], 404);
        }

        $metrics = $this->getDashboardMetrics($store);

        return response()->json([
            "success" => true,
            "metrics" => $metrics,
            "updated_at" => Carbon::now()->format("H:i:s"),
        ]);
    }

    /**
     * API endpoint para obtener pedidos recientes (AJAX)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getRecentOrdersAjax(Request $request)
    {
        $store = $request->user()->store;

        if (!$store) {
            return response()->json(["error" => "Store not found"], 404);
        }

        $orders = $this->getRecentOrders($store, 5);

        return response()->json([
            "success" => true,
            "orders" => $orders->map(function ($order) {
                return [
                    "id" => $order->id,
                    "customer_name" => $order->customer_name,
                    "total" => number_format($order->total, 2),
                    "status" => $order->status->value,
                    "payment_status" => $order->payment_status->value,
                    "created_at" => $order->created_at->format("d/m H:i"),
                    "whatsapp_url" => $order->whatsapp_url,
                    "view_url" => route("panel.orders.show", $order),
                ];
            }),
            "updated_at" => Carbon::now()->format("H:i:s"),
        ]);
    }
}
