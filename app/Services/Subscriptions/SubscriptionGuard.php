<?php

namespace App\Services\Subscriptions;

use App\Enums\SubscriptionStatus;
use App\Models\Store;
use RuntimeException;

/**
 * Subscription Guard
 * 
 * Valida que una tienda pueda realizar operaciones según el estado de su suscripción.
 * 
 * Reglas:
 * - ACTIVE: todas las operaciones permitidas
 * - PAST_DUE: operaciones limitadas (no crear boletas, no enviar comprobantes)
 * - SUSPENDED: operaciones críticas bloqueadas (no crear órdenes, boletas, etc.)
 */
class SubscriptionGuard
{
    /**
     * Verifica que la tienda pueda crear boletas.
     * 
     * @param Store $store Tienda
     * @throws RuntimeException Si la suscripción está en past_due o suspended
     */
    public static function ensureCanIssueReceipts(Store $store): void
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            throw new RuntimeException('No tienes una suscripción activa.');
        }

        if ($subscription->status === SubscriptionStatus::PAST_DUE) {
            throw new RuntimeException('Tu suscripción tiene una factura pendiente. Paga tu factura para continuar emitiendo boletas.');
        }

        if ($subscription->status === SubscriptionStatus::SUSPENDED) {
            throw new RuntimeException('Tu suscripción está suspendida por falta de pago. Paga tu factura para reactivar.');
        }

        if ($subscription->status !== SubscriptionStatus::ACTIVE) {
            throw new RuntimeException('Tu suscripción no está activa. Contacta con soporte.');
        }
    }

    /**
     * Verifica que la tienda pueda crear órdenes.
     * 
     * @param Store $store Tienda
     * @throws RuntimeException Si la suscripción está suspendida
     */
    public static function ensureCanCreateOrders(Store $store): void
    {
        $subscription = $store->subscription;

        if (!$subscription) {
            throw new RuntimeException('No tienes una suscripción activa.');
        }

        if ($subscription->status === SubscriptionStatus::SUSPENDED) {
            throw new RuntimeException('Tu suscripción está suspendida por falta de pago. Paga tu factura para reactivar.');
        }

        // past_due permite crear órdenes, solo limita boletas
    }

    /**
     * Verifica que la tienda pueda enviar comprobantes (SUNAT, WhatsApp, Email).
     * 
     * @param Store $store Tienda
     * @throws RuntimeException Si la suscripción está en past_due o suspended
     */
    public static function ensureCanSendComprobantes(Store $store): void
    {
        self::ensureCanIssueReceipts($store); // Misma lógica que boletas
    }
}

