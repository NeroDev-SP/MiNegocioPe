<?php

namespace App\Jobs;

use App\Models\Order;
use App\Models\Store;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class AggregateDailyMetricsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $storeId;
    protected $date;

    /**
     * Create a new job instance.
     *
     * @param int|null $storeId ID de la tienda (opcional, si null procesa todas)
     * @param string|null $date Fecha Y-m-d (opcional, default yesterday)
     */
    public function __construct(?int $storeId = null, ?string $date = null)
    {
        $this->storeId = $storeId;
        $this->date = $date ?? Carbon::yesterday()->format('Y-m-d');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        if ($this->storeId) {
            $this->aggregateStore($this->storeId, $this->date);
        } else {
            // Si no se pasa ID, despachar jobs para todas las tiendas activas
            Store::where('is_active', true)->chunk(100, function ($stores) {
                foreach ($stores as $store) {
                    self::dispatch($store->id, $this->date);
                }
            });
        }
    }

    protected function aggregateStore(int $storeId, string $date)
    {
        // Calcular métricas del día (usando índices optimizados)
        $metrics = Order::where('store_id', $storeId)
            ->whereDate('created_at', $date)
            ->where('status', '!=', 'cancelled') // Ignorar canceladas
            ->selectRaw('count(*) as count, sum(total) as sales')
            ->first();

        $receiptsCount = \App\Models\OrderReceipt::where('store_id', $storeId)
            ->whereDate('created_at', $date)
            ->count();

        // Guardar o actualizar (Upsert)
        DB::table('store_daily_metrics')->updateOrInsert(
            [
                'store_id' => $storeId,
                'date' => $date, // 'Y-m-d'
            ],
            [
                'total_orders' => $metrics->count ?? 0,
                'total_sales' => $metrics->sales ?? 0,
                'total_receipts' => $receiptsCount,
                'updated_at' => now(),
            ]
        );
    }
}
