<?php

namespace App\Services;

use App\Services\Operations\DashboardMetricsService;

use App\Enums\PaymentStatus;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\Payment;
use App\Models\Store;
use Carbon\Carbon;

class DashboardQueryService
{
    /**
     * Obtiene las métricas del dashboard para una tienda.
     *
     * Solo consulta, no muta estado, no dispara eventos.
     */
    public static function get(Store $store): array
    {
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();

        return [
            'sales_today' => Order::where('store_id', $store->id)
                ->where('payment_status', PaymentStatus::PAID->value)
                ->whereDate('created_at', $today)
                ->sum('total'),

            'sales_month' => Order::where('store_id', $store->id)
                ->where('payment_status', PaymentStatus::PAID->value)
                ->where('created_at', '>=', $monthStart)
                ->sum('total'),

            'orders_today' => Order::where('store_id', $store->id)
                ->whereDate('created_at', $today)
                ->count(),

            'pending_payments' => Payment::whereHas('order', function ($q) use ($store) {
                    $q->where('store_id', $store->id);
                })
                ->where('status', PaymentStatus::PENDING->value)
                ->count(),

            'recent_orders' => Order::where('store_id', $store->id)
                ->latest()
                ->limit(5)
                ->get(),

            'recent_activity' => ActivityLog::where('store_id', $store->id)
                ->latest()
                ->limit(5)
                ->get(),
        ];
    }
}

