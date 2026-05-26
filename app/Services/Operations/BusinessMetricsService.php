<?php

namespace App\Services\Operations;

use App\Models\Order;
use App\Models\OrderReceipt;
use App\Models\Store;
use Carbon\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Business Metrics Service
 * 
 * Métricas de negocio para análisis y toma de decisiones.
 * Usado en dashboard CEO/admin para entender el rendimiento del negocio.
 * 
 * Métricas incluidas:
 * - Ventas del mes
 * - Ticket promedio
 * - Órdenes → boletas (%)
 * - WhatsApp delivery rate
 * - SUNAT acceptance rate
 * - Plan usage vs límite
 * - Comparación vs mes anterior
 */
class BusinessMetricsService
{
    /**
     * Obtiene todas las métricas de negocio para un store.
     * 
     * @param Store $store Tienda
     * @param Carbon|null $month Mes a analizar (default: mes actual)
     * @return array Métricas de negocio
     */
    public static function getMetrics(Store $store, ?Carbon $month = null): array
    {
        $month = $month ?? Carbon::now();
        $monthStart = $month->copy()->startOfMonth();
        $monthEnd = $month->copy()->endOfMonth();
        
        // Cache por 1 hora para mejorar performance
        $cacheKey = "business_metrics:{$store->id}:{$month->format('Y-m')}";
        
        return Cache::remember($cacheKey, 3600, function () use ($store, $monthStart, $monthEnd, $month) {
            return [
                // Métricas del mes actual
                'current_month' => self::calculateMonthMetrics($store, $monthStart, $monthEnd),
                
                // Métricas del mes anterior (comparación)
                'previous_month' => self::calculateMonthMetrics(
                    $store,
                    $month->copy()->subMonth()->startOfMonth(),
                    $month->copy()->subMonth()->endOfMonth()
                ),
                
                // Cálculos comparativos
                'comparison' => self::calculateComparison(
                    self::calculateMonthMetrics($store, $monthStart, $monthEnd),
                    self::calculateMonthMetrics(
                        $store,
                        $month->copy()->subMonth()->startOfMonth(),
                        $month->copy()->subMonth()->endOfMonth()
                    )
                ),
            ];
        });
    }

    /**
     * Calcula métricas para un período específico.
     * 
     * @param Store $store Tienda
     * @param Carbon $start Fecha inicio
     * @param Carbon $end Fecha fin
     * @return array Métricas del período
     */
    protected static function calculateMonthMetrics(Store $store, Carbon $start, Carbon $end): array
    {
        // Órdenes del período
        $orders = Order::where('store_id', $store->id)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        // Boletas del período
        $receipts = OrderReceipt::where('store_id', $store->id)
            ->whereBetween('created_at', [$start, $end])
            ->get();

        // Ventas totales (suma de totales de órdenes pagadas)
        $totalSales = $orders->where('status', 'paid')->sum('total');

        // Ticket promedio (promedio de órdenes pagadas)
        $paidOrders = $orders->where('status', 'paid');
        $averageTicket = $paidOrders->count() > 0 
            ? $totalSales / $paidOrders->count() 
            : 0;

        // Conversión órdenes → boletas (%)
        $ordersCount = $orders->count();
        $receiptsCount = $receipts->count();
        $conversionRate = $ordersCount > 0 
            ? ($receiptsCount / $ordersCount) * 100 
            : 0;

        // WhatsApp delivery rate
        $whatsappStats = self::calculateWhatsAppDeliveryRate($receipts);

        // SUNAT acceptance rate
        $sunatStats = self::calculateSunatAcceptanceRate($receipts);

        // Plan usage
        $planUsage = self::calculatePlanUsage($store, $receipts->count(), $start, $end);

        return [
            'period' => [
                'start' => $start->toDateString(),
                'end' => $end->toDateString(),
            ],
            'sales' => [
                'total' => round($totalSales, 2),
                'currency' => $store->currency ?? 'PEN',
                'orders_count' => $ordersCount,
                'paid_orders_count' => $paidOrders->count(),
            ],
            'average_ticket' => round($averageTicket, 2),
            'conversion_rate' => [
                'orders' => $ordersCount,
                'receipts' => $receiptsCount,
                'percentage' => round($conversionRate, 1),
            ],
            'whatsapp_delivery' => $whatsappStats,
            'sunat_acceptance' => $sunatStats,
            'plan_usage' => $planUsage,
        ];
    }

    /**
     * Calcula tasa de entrega por WhatsApp.
     * 
     * @param \Illuminate\Support\Collection $receipts Boletas del período
     * @return array Estadísticas de WhatsApp
     */
    protected static function calculateWhatsAppDeliveryRate($receipts): array
    {
        if ($receipts->isEmpty()) {
            return [
                'total' => 0,
                'sent' => 0,
                'failed' => 0,
                'rate' => 0,
            ];
        }

        $sent = 0;
        $failed = 0;

        foreach ($receipts as $receipt) {
            $deliveryMeta = $receipt->delivery_metadata ?? [];
            $lastResults = $deliveryMeta['last_delivery_results'] ?? [];

            if ($lastResults['whatsapp_sent'] ?? false) {
                $sent++;
            } elseif ($lastResults['whatsapp_failed'] ?? false) {
                $failed++;
            }
        }

        $total = $receipts->count();
        $rate = $total > 0 ? ($sent / $total) * 100 : 0;

        return [
            'total' => $total,
            'sent' => $sent,
            'failed' => $failed,
            'rate' => round($rate, 1),
        ];
    }

    /**
     * Calcula tasa de aceptación SUNAT.
     * 
     * @param \Illuminate\Support\Collection $receipts Boletas del período
     * @return array Estadísticas de SUNAT
     */
    protected static function calculateSunatAcceptanceRate($receipts): array
    {
        if ($receipts->isEmpty()) {
            return [
                'total' => 0,
                'accepted' => 0,
                'rejected' => 0,
                'pending' => 0,
                'rate' => 0,
            ];
        }

        $accepted = 0;
        $rejected = 0;
        $pending = 0;

        foreach ($receipts as $receipt) {
            if ($receipt->sunat_status === 'accepted') {
                $accepted++;
            } elseif ($receipt->sunat_status === 'rejected') {
                $rejected++;
            } elseif (in_array($receipt->sunat_status, ['pending', 'sent'])) {
                $pending++;
            }
        }

        $total = $receipts->count();
        $processed = $accepted + $rejected; // Solo contar procesados
        $rate = $processed > 0 ? ($accepted / $processed) * 100 : 0;

        return [
            'total' => $total,
            'accepted' => $accepted,
            'rejected' => $rejected,
            'pending' => $pending,
            'rate' => round($rate, 1),
        ];
    }

    /**
     * Calcula uso del plan vs límite.
     * 
     * @param Store $store Tienda
     * @param int $receiptsCount Cantidad de boletas emitidas
     * @param Carbon $start Fecha inicio
     * @param Carbon $end Fecha fin
     * @return array Uso del plan
     */
    protected static function calculatePlanUsage(Store $store, int $receiptsCount, Carbon $start, Carbon $end): array
    {
        $subscription = $store->subscription;
        
        if (!$subscription) {
            return [
                'plan_name' => null,
                'used' => $receiptsCount,
                'limit' => null,
                'percentage' => 0,
                'unlimited' => true,
            ];
        }

        $metadata = $subscription->metadata ?? [];
        $planSnapshot = $metadata['plan_snapshot'] ?? [];
        $receiptsLimit = $planSnapshot['max_receipts_per_month'] ?? null;

        $percentage = $receiptsLimit ? ($receiptsCount / $receiptsLimit) * 100 : 0;

        return [
            'plan_name' => $planSnapshot['name'] ?? 'Sin plan',
            'used' => $receiptsCount,
            'limit' => $receiptsLimit,
            'percentage' => round($percentage, 1),
            'unlimited' => $receiptsLimit === null,
        ];
    }

    /**
     * Calcula comparación entre dos períodos.
     * 
     * @param array $current Métricas del período actual
     * @param array $previous Métricas del período anterior
     * @return array Comparación
     */
    protected static function calculateComparison(array $current, array $previous): array
    {
        $calculateChange = function ($current, $previous) {
            if ($previous == 0) {
                return $current > 0 ? 100 : 0;
            }
            return (($current - $previous) / $previous) * 100;
        };

        return [
            'sales' => [
                'change' => round($calculateChange($current['sales']['total'], $previous['sales']['total']), 1),
                'direction' => $current['sales']['total'] >= $previous['sales']['total'] ? 'up' : 'down',
            ],
            'average_ticket' => [
                'change' => round($calculateChange($current['average_ticket'], $previous['average_ticket']), 1),
                'direction' => $current['average_ticket'] >= $previous['average_ticket'] ? 'up' : 'down',
            ],
            'conversion_rate' => [
                'change' => round($calculateChange($current['conversion_rate']['percentage'], $previous['conversion_rate']['percentage']), 1),
                'direction' => $current['conversion_rate']['percentage'] >= $previous['conversion_rate']['percentage'] ? 'up' : 'down',
            ],
            'whatsapp_delivery' => [
                'change' => round($calculateChange($current['whatsapp_delivery']['rate'], $previous['whatsapp_delivery']['rate']), 1),
                'direction' => $current['whatsapp_delivery']['rate'] >= $previous['whatsapp_delivery']['rate'] ? 'up' : 'down',
            ],
            'sunat_acceptance' => [
                'change' => round($calculateChange($current['sunat_acceptance']['rate'], $previous['sunat_acceptance']['rate']), 1),
                'direction' => $current['sunat_acceptance']['rate'] >= $previous['sunat_acceptance']['rate'] ? 'up' : 'down',
            ],
        ];
    }

    /**
     * Limpia el cache de métricas para un store.
     * 
     * @param Store $store Tienda
     * @param Carbon|null $month Mes a limpiar (null = todos)
     */
    public static function clearCache(Store $store, ?Carbon $month = null): void
    {
        if ($month) {
            $cacheKey = "business_metrics:{$store->id}:{$month->format('Y-m')}";
            Cache::forget($cacheKey);
        } else {
            // Limpiar todos los meses (pattern matching)
            // Nota: Laravel cache no soporta pattern delete directamente
            // Se recomienda usar Redis o implementar tag-based cache
            Cache::tags(["business_metrics:{$store->id}"])->flush();
        }
    }
}

