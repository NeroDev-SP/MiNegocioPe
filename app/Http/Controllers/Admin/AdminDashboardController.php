<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Models\User;
use App\Models\Order;
use App\Models\Subscription;
use App\Enums\SubscriptionStatus;
use App\Services\DefaultImageService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

/**
 * Admin Dashboard Controller
 *
 * Proporciona métricas y gestión completa del sistema:
 * - Estadísticas globales de tiendas y usuarios
 * - Métricas de suscripciones y ingresos
 * - Alertas de tiendas con problemas
 * - Estado del sistema de imágenes
 * - Actividad reciente del sistema
 */
class AdminDashboardController extends Controller
{
    /**
     * Muestra el dashboard principal del administrador
     *
     * @return \Illuminate\View\View
     */
    public function index()
    {
        // Métricas principales del sistema
        $systemMetrics = $this->getSystemMetrics();

        // Métricas de suscripciones e ingresos
        $subscriptionMetrics = $this->getSubscriptionMetrics();

        // Tiendas recientes y actividad
        $recentActivity = $this->getRecentActivity();

        // Alertas del sistema
        $systemAlerts = $this->getSystemAlerts();

        // Estado del sistema de imágenes
        $imageSystemStatus = DefaultImageService::getSystemImageStats();

        // Métricas de crecimiento
        $growthMetrics = $this->getGrowthMetrics();

        return view(
            "admin.dashboard",
            compact(
                "systemMetrics",
                "subscriptionMetrics",
                "recentActivity",
                "systemAlerts",
                "imageSystemStatus",
                "growthMetrics",
            ),
        );
    }

    /**
     * Obtiene las métricas principales del sistema
     *
     * @return array
     */
    private function getSystemMetrics(): array
    {
        $today = Carbon::today();
        $thisMonth = Carbon::now()->startOfMonth();

        return [
            "stores" => [
                "total" => Store::count(),
                "active" => Store::where("is_active", true)->count(),
                "inactive" => Store::where("is_active", false)->count(),
                "new_today" => Store::whereDate("created_at", $today)->count(),
                "new_this_month" => Store::where(
                    "created_at",
                    ">=",
                    $thisMonth,
                )->count(),
            ],
            "users" => [
                "total" => User::count(),
                "active" => User::whereNull("banned_at")->count(),
                "banned" => User::whereNotNull("banned_at")->count(),
                "admins" => User::where("role", User::ROLE_ADMIN)->count(),
                "owners" => User::where("role", User::ROLE_OWNER)->count(),
                "new_today" => User::whereDate("created_at", $today)->count(),
            ],
            "orders" => [
                "total_today" => Order::whereDate(
                    "created_at",
                    $today,
                )->count(),
                "total_this_month" => Order::where(
                    "created_at",
                    ">=",
                    $thisMonth,
                )->count(),
                "total_revenue_today" => Order::whereDate("created_at", $today)
                    ->where("payment_status", "paid")
                    ->sum("total"),
                "total_revenue_month" => Order::where(
                    "created_at",
                    ">=",
                    $thisMonth,
                )
                    ->where("payment_status", "paid")
                    ->sum("total"),
            ],
        ];
    }

    /**
     * Obtiene métricas de suscripciones e ingresos
     *
     * @return array
     */
    private function getSubscriptionMetrics(): array
    {
        $activeSubscriptions = Subscription::where(
            "status",
            SubscriptionStatus::ACTIVE,
        )->count();
        $expiredSubscriptions = Subscription::where(
            "status",
            SubscriptionStatus::EXPIRED,
        )->count();
        $trialSubscriptions = Subscription::where(
            "status",
            SubscriptionStatus::TRIAL,
        )->count();
        $cancelledSubscriptions = Subscription::where(
            "status",
            SubscriptionStatus::CANCELLED,
        )->count();

        // Suscripciones que vencen pronto (próximos 7 días)
        $expiringSoon = Subscription::where(
            "status",
            SubscriptionStatus::ACTIVE,
        )
            ->where("ends_at", "<=", Carbon::now()->addDays(7))
            ->count();

        // Distribución por plan
        $planDistribution = DB::table("subscriptions")
            ->join("plans", "subscriptions.plan_id", "=", "plans.id")
            ->where("subscriptions.status", SubscriptionStatus::ACTIVE->value)
            ->select("plans.name", DB::raw("count(*) as count"))
            ->groupBy("plans.name")
            ->get()
            ->pluck("count", "name")
            ->toArray();

        // Ingresos estimados mensuales
        $monthlyRevenue = DB::table("subscriptions")
            ->join("plans", "subscriptions.plan_id", "=", "plans.id")
            ->where("subscriptions.status", SubscriptionStatus::ACTIVE->value)
            ->sum("plans.price_monthly");

        return [
            "active" => $activeSubscriptions,
            "expired" => $expiredSubscriptions,
            "trial" => $trialSubscriptions,
            "cancelled" => $cancelledSubscriptions,
            "expiring_soon" => $expiringSoon,
            "plan_distribution" => $planDistribution,
            "estimated_monthly_revenue" => $monthlyRevenue,
            "total_subscriptions" =>
                $activeSubscriptions +
                $expiredSubscriptions +
                $trialSubscriptions,
        ];
    }

    /**
     * Obtiene la actividad reciente del sistema
     *
     * @return array
     */
    private function getRecentActivity(): array
    {
        // Tiendas más recientes
        $recentStores = Store::with(["subscription.plan"])
            ->orderBy("created_at", "desc")
            ->limit(10)
            ->get()
            ->map(function ($store) {
                return [
                    "id" => $store->id,
                    "name" => $store->name,
                    "slug" => $store->slug,
                    "business_type" =>
                        $store->business_type?->label() ?? "No definido",
                    "is_active" => $store->is_active,
                    "plan_name" =>
                        $store->subscription?->plan?->name ?? "Sin plan",
                    "created_at" => $store->created_at,
                    "created_at_human" => $store->created_at->diffForHumans(),
                ];
            });

        // Usuarios más recientes
        $recentUsers = User::with("store")
            ->orderBy("created_at", "desc")
            ->limit(10)
            ->get()
            ->map(function ($user) {
                return [
                    "id" => $user->id,
                    "name" => $user->name,
                    "email" => $user->email,
                    "role" => $user->role,
                    "store_name" => $user->store?->name,
                    "is_banned" => $user->banned_at !== null,
                    "created_at" => $user->created_at,
                    "created_at_human" => $user->created_at->diffForHumans(),
                ];
            });

        // Pedidos recientes de todas las tiendas
        $recentOrders = Order::with(["store"])
            ->orderBy("created_at", "desc")
            ->limit(10)
            ->get()
            ->map(function ($order) {
                return [
                    "id" => $order->id,
                    "store_name" => $order->store->name,
                    "customer_name" => $order->customer_name,
                    "total" => $order->total,
                    "currency" => $order->currency,
                    "status" => $order->status->value,
                    "payment_status" => $order->payment_status->value,
                    "created_at" => $order->created_at,
                    "created_at_human" => $order->created_at->diffForHumans(),
                ];
            });

        return [
            "recent_stores" => $recentStores,
            "recent_users" => $recentUsers,
            "recent_orders" => $recentOrders,
        ];
    }

    /**
     * Obtiene alertas del sistema que requieren atención
     *
     * @return array
     */
    private function getSystemAlerts(): array
    {
        $alerts = [];

        // Suscripciones que vencen en los próximos 3 días
        $criticalExpiring = Subscription::where(
            "status",
            SubscriptionStatus::ACTIVE,
        )
            ->where("ends_at", "<=", Carbon::now()->addDays(3))
            ->count();

        if ($criticalExpiring > 0) {
            $alerts[] = [
                "type" => "error",
                "title" => "Suscripciones por vencer",
                "message" => "{$criticalExpiring} suscripciones vencen en los próximos 3 días",
                "action" => [
                    "text" => "Ver suscripciones",
                    "url" => route("admin.stores.index", [
                        "filter" => "expiring",
                    ]),
                ],
            ];
        }

        // Tiendas inactivas recientes
        $recentlyInactive = Store::where("is_active", false)
            ->where("updated_at", ">=", Carbon::now()->subDays(7))
            ->count();

        if ($recentlyInactive > 0) {
            $alerts[] = [
                "type" => "warning",
                "title" => "Tiendas desactivadas recientemente",
                "message" => "{$recentlyInactive} tiendas fueron desactivadas en la última semana",
                "action" => [
                    "text" => "Revisar tiendas",
                    "url" => route("admin.stores.index", [
                        "status" => "inactive",
                    ]),
                ],
            ];
        }

        // Usuarios baneados recientemente
        $recentlyBanned = User::whereNotNull("banned_at")
            ->where("banned_at", ">=", Carbon::now()->subDays(7))
            ->count();

        if ($recentlyBanned > 0) {
            $alerts[] = [
                "type" => "info",
                "title" => "Usuarios baneados recientemente",
                "message" => "{$recentlyBanned} usuarios fueron baneados en la última semana",
                "action" => [
                    "text" => "Ver usuarios",
                    "url" => route("admin.users.index", ["status" => "banned"]),
                ],
            ];
        }

        // Error en imágenes del sistema
        // Comentado: Alerta no crítica para el funcionamiento del sistema
        // $imageStats = DefaultImageService::getSystemImageStats();
        // if ($imageStats["completion_percentage"] < 100) {
        //     $missing = $imageStats["total_missing"];
        //     $alerts[] = [
        //         "type" => "warning",
        //         "title" => "Sistema de imágenes incompleto",
        //         "message" => "Faltan {$missing} imágenes por defecto del sistema",
        //         "action" => [
        //             "text" => "Ver detalles",
        //             "url" => "#image-system-status",
        //         ],
        //     ];
        // }

        return $alerts;
    }

    /**
     * Obtiene métricas de crecimiento del sistema
     *
     * @return array
     */
    private function getGrowthMetrics(): array
    {
        $today = Carbon::today();
        $yesterday = Carbon::yesterday();
        $thisMonth = Carbon::now()->startOfMonth();
        $lastMonth = Carbon::now()->subMonth()->startOfMonth();
        $lastMonthEnd = Carbon::now()->subMonth()->endOfMonth();

        // Crecimiento diario
        $storesToday = Store::whereDate("created_at", $today)->count();
        $storesYesterday = Store::whereDate("created_at", $yesterday)->count();
        $dailyGrowth =
            $storesYesterday > 0
                ? (($storesToday - $storesYesterday) / $storesYesterday) * 100
                : 0;

        // Crecimiento mensual
        $storesThisMonth = Store::where(
            "created_at",
            ">=",
            $thisMonth,
        )->count();
        $storesLastMonth = Store::whereBetween("created_at", [
            $lastMonth,
            $lastMonthEnd,
        ])->count();
        $monthlyGrowth =
            $storesLastMonth > 0
                ? (($storesThisMonth - $storesLastMonth) / $storesLastMonth) *
                    100
                : 0;

        // Crecimiento de ingresos
        $revenueThisMonth = Order::where("created_at", ">=", $thisMonth)
            ->where("payment_status", "paid")
            ->sum("total");
        $revenueLastMonth = Order::whereBetween("created_at", [
            $lastMonth,
            $lastMonthEnd,
        ])
            ->where("payment_status", "paid")
            ->sum("total");
        $revenueGrowth =
            $revenueLastMonth > 0
                ? (($revenueThisMonth - $revenueLastMonth) /
                        $revenueLastMonth) *
                    100
                : 0;

        // Tasa de conversión (tiendas que hacen al menos 1 pedido)
        $totalStores = Store::count();
        $storesWithOrders = Store::has("orders")->count();
        $conversionRate =
            $totalStores > 0 ? ($storesWithOrders / $totalStores) * 100 : 0;

        return [
            "daily_growth" => round($dailyGrowth, 1),
            "monthly_growth" => round($monthlyGrowth, 1),
            "revenue_growth" => round($revenueGrowth, 1),
            "conversion_rate" => round($conversionRate, 1),
            "stores_today" => $storesToday,
            "stores_yesterday" => $storesYesterday,
            "stores_this_month" => $storesThisMonth,
            "stores_last_month" => $storesLastMonth,
        ];
    }

    /**
     * API endpoint para obtener métricas actualizadas (AJAX)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getMetrics(Request $request)
    {
        $metrics = [
            "system" => $this->getSystemMetrics(),
            "subscriptions" => $this->getSubscriptionMetrics(),
            "growth" => $this->getGrowthMetrics(),
        ];

        return response()->json([
            "success" => true,
            "metrics" => $metrics,
            "updated_at" => Carbon::now()->format("H:i:s"),
        ]);
    }

    /**
     * API endpoint para obtener alertas actualizadas (AJAX)
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function getAlerts(Request $request)
    {
        $alerts = $this->getSystemAlerts();

        return response()->json([
            "success" => true,
            "alerts" => $alerts,
            "count" => count($alerts),
        ]);
    }
}
