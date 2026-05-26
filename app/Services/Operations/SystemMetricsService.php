<?php

namespace App\Services\Operations;

use App\Enums\SubscriptionStatus;
use App\Models\ActivityLog;
use App\Models\Order;
use App\Models\OrderReceipt;
use App\Models\Subscription;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * System Metrics Service
 * 
 * Proporciona métricas internas del sistema (read-only).
 * Usado para monitoreo y dashboard administrativo.
 */
class SystemMetricsService
{
    /**
     * Obtiene todas las métricas del sistema.
     * 
     * @return array Métricas del sistema
     */
    public static function getMetrics(): array
    {
        $now = Carbon::now();
        $today = $now->copy()->startOfDay();
        $last24Hours = $now->copy()->subHours(24);

        return [
            // Órdenes hoy
            'orders_today' => Order::whereDate('created_at', $today)->count(),

            // Boletas hoy
            'receipts_today' => OrderReceipt::whereDate('created_at', $today)->count(),

            // SUNAT: pendientes y rechazadas
            'sunat_pending' => OrderReceipt::whereNull('sunat_accepted_at')
                ->whereNotNull('sunat_status')
                ->where('sunat_status', 'sent')
                ->count(),
            'sunat_rejected' => OrderReceipt::whereNotNull('sunat_error')
                ->where('sunat_status', 'rejected')
                ->count(),

            // Suscripciones por estado
            'subscriptions_active' => Subscription::where('status', SubscriptionStatus::ACTIVE)
                ->where('is_active', true)
                ->count(),
            'subscriptions_past_due' => Subscription::where('status', SubscriptionStatus::PAST_DUE)
                ->where('is_active', true)
                ->count(),
            'subscriptions_suspended' => Subscription::where('status', SubscriptionStatus::SUSPENDED)
                ->where('is_active', true)
                ->count(),

            // Errores críticos últimas 24h
            'critical_errors_24h' => ActivityLog::where('created_at', '>=', $last24Hours)
                ->whereIn('action', [
                    'subscription_suspended',
                    'subscription_past_due',
                    'plan_limit_exceeded',
                    'rate_limited',
                    'sunat_error',
                ])
                ->count(),

            // Estadísticas adicionales
            'total_stores' => DB::table('stores')->whereNull('deleted_at')->count(),
            'total_active_subscriptions' => Subscription::where('is_active', true)->count(),
            'total_orders' => Order::count(),
            'total_receipts' => OrderReceipt::count(),
        ];
    }
}

