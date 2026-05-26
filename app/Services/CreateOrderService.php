<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Order;
use App\Models\Store;
use App\Services\Onboarding\OnboardingService;
use App\Services\Operations\BusinessMetricsService;
use App\Services\Security\PlanLimitService;
use App\Services\Subscriptions\SubscriptionGuard;
use App\Services\TaxCalculator;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use RuntimeException;
use Carbon\Carbon;

class CreateOrderService
{
    /**
     * Crea una orden completa con sus items y cálculos fiscales.
     */
    public static function execute(
        Store $store,
        array $items,
        array $customerData = [],
        bool $taxIncluded = false
    ): Order {
        // 0️⃣ Verificar que la suscripción permita crear órdenes (suspended bloquea)
        SubscriptionGuard::ensureCanCreateOrders($store);

        // 0️⃣ Verificar límite de plan (antes de procesar)
        PlanLimitService::checkLimit($store, 'orders_per_month');

        self::assertStoreIsReady($store);

        $normalizedItems = self::normalizeItems($store, $items, $taxIncluded);

        $totals = self::calculateTotals($normalizedItems, $store->currency ?? 'PEN');

        $order = DB::transaction(function () use ($store, $normalizedItems, $customerData, $totals) {
            // Generar el siguiente número de pedido para esta tienda
            $orderNumber = Order::getNextOrderNumber($store->id);

            $order = Order::create([
                'store_id' => $store->id,
                'order_number' => $orderNumber, // Número visible por tienda (#1, #2, #3...)
                'customer_name' => $customerData['name'] ?? null,
                'customer_phone' => $customerData['phone'] ?? null,
                'customer_email' => $customerData['email'] ?? null,
                'status' => OrderStatus::PENDING,
                'payment_status' => PaymentStatus::PENDING,
                'currency' => $totals['currency'],
                'subtotal' => $totals['subtotal'],
                'tax' => $totals['tax'],
                'tax_rate' => $totals['tax_rate'],
                'total' => $totals['total'],
                'document_type' => $customerData['document_type'] ?? null,
                'document_number' => $customerData['document_number'] ?? null,
                'billing_name' => $customerData['billing_name'] ?? null,
                'billing_document' => $customerData['billing_document'] ?? null,
                'billing_address' => $customerData['billing_address'] ?? null,
            ]);

            foreach ($normalizedItems as $item) {
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $item['product_id'],
                    'product_name' => $item['product_name'],
                    'product_sku' => $item['product_sku'],
                    'currency' => $totals['currency'],
                    'tax_rate' => $item['tax_rate'],
                    'tax_amount' => $item['tax_amount'],
                    'price' => $item['price'],
                    'quantity' => $item['quantity'],
                    'subtotal' => $item['subtotal'],
                    'total' => $item['total'],
                ]);
            }

            return $order->load('items');
        });

        // Marcar onboarding: primera orden creada
        $ordersCount = Order::where('store_id', $store->id)->count();
        if ($ordersCount === 1) {
            OnboardingService::markCompleted($store, 'create_first_order');
        }

        // Invalidar cache de métricas de negocio (el mes actual)
        try {
            BusinessMetricsService::clearCache($store, Carbon::now());
        } catch (\Exception $e) {
            // No fallar si el cache falla
            Log::warning("Error al limpiar cache de métricas: " . $e->getMessage());
        }

        return $order;
    }

    /**
     * La tienda debe estar activa, tener moneda y una suscripción trial/active válida.
     */
    protected static function assertStoreIsReady(Store $store): void
    {
        if (!$store->is_active) {
            throw new RuntimeException('La tienda está inactiva.');
        }

        if (!$store->currency) {
            throw new RuntimeException('La tienda no tiene moneda configurada.');
        }

        $subscription = $store->subscription;

        if (!$subscription) {
            throw new RuntimeException('La tienda no tiene suscripción.');
        }

        // past_due permite crear órdenes (soft lock), solo suspended bloquea
        $isValidStatus = in_array($subscription->status?->value, ['trial', 'active', 'past_due'], true);
        $isWithinDates = !$subscription->ends_at || $subscription->ends_at->isFuture() || ($subscription->grace_ends_at && $subscription->grace_ends_at->isFuture());

        if (!$subscription->is_active || !$isValidStatus || !$isWithinDates) {
            throw new RuntimeException('La suscripción de la tienda no es válida.');
        }
    }

    /**
     * Normaliza y valida ítems; calcula snapshots por ítem.
     *
     * @return array<int,array<string,mixed>>
     */
    protected static function normalizeItems(Store $store, array $items, bool $taxIncluded): array
    {
        if (empty($items)) {
            throw new RuntimeException('La orden debe tener al menos un ítem.');
        }

        $normalized = [];

        foreach ($items as $index => $input) {
            $productId = $input['product_id'] ?? null;
            $quantity = $input['quantity'] ?? null;

            if (!$productId || $quantity === null) {
                throw new RuntimeException("Ítem {$index}: product_id y quantity son obligatorios.");
            }

            if (!is_numeric($quantity) || $quantity <= 0) {
                throw new RuntimeException("Ítem {$index}: quantity debe ser > 0.");
            }

            $product = Product::where('store_id', $store->id)
                ->where('id', $productId)
                ->where('is_active', true)
                ->first();

            if (!$product) {
                throw new RuntimeException("Ítem {$index}: producto inválido o inactivo para la tienda.");
            }

            $taxRate = (float) ($product->tax_rate ?? 0);
            $isTaxable = $product->taxable ?? true;
            $taxRate = $isTaxable ? (float) ($product->tax_rate ?? 18) : 0.0;
            $taxIncludedForItem = $product->is_tax_included ?? $taxIncluded;

            $unitCalc = TaxCalculator::calculate(
                amount: (float) $product->price,
                taxable: $isTaxable,
                taxRate: $taxRate,
                taxIncluded: (bool) $taxIncludedForItem
            );

            $qty = (int) $quantity;

            $normalized[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'product_sku' => $product->sku,
                'price' => (float) $product->price,
                'tax_rate' => $taxRate,
                'tax_amount' => round($unitCalc['tax'] * $qty, 2),
                'subtotal' => round($unitCalc['subtotal'] * $qty, 2),
                'total' => round($unitCalc['total'] * $qty, 2),
                'quantity' => $qty,
            ];
        }

        return $normalized;
    }

    /**
     * Suma totales de la orden.
     *
     * @param array<int,array<string,mixed>> $items
     *
     * @return array{subtotal:float,tax:float,total:float,tax_rate:float,currency:string}
     */
    protected static function calculateTotals(array $items, string $currency): array
    {
        $subtotal = 0.0;
        $tax = 0.0;
        $total = 0.0;
        $taxRate = null;

        foreach ($items as $item) {
            $subtotal += $item['subtotal'];
            $tax += $item['tax_amount'];
            $total += $item['total'];
        }

        return [
            'subtotal' => round($subtotal, 2),
            'tax' => round($tax, 2),
            'total' => round($total, 2),
            'tax_rate' => $taxRate,
            'currency' => $currency,
        ];
    }
}
