<?php

namespace App\Services\Notifications;

use App\Enums\SubscriptionStatus;
use App\Models\NotificationSent;
use App\Models\OrderReceipt;
use App\Models\Store;
use App\Models\SubscriptionInvoice;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

/**
 * Notification Rule Service
 * 
 * Define y evalúa reglas de notificaciones proactivas.
 * 
 * Reglas:
 * - 80% de límite del plan
 * - SUNAT pendiente > X horas
 * - Invoice por vencer
 * - Suscripción past_due
 * - Error crítico
 */
class NotificationRuleService
{
    /**
     * Verifica si una notificación ya fue enviada hoy (idempotencia).
     */
    public static function wasSentToday(Store $store, string $notificationType): bool
    {
        return NotificationSent::where('store_id', $store->id)
            ->where('notification_type', $notificationType)
            ->whereDate('sent_at', Carbon::today())
            ->exists();
    }

    /**
     * Registra que una notificación fue enviada.
     */
    public static function markAsSent(
        Store $store,
        string $notificationType,
        string $channel,
        array $metadata = []
    ): void {
        NotificationSent::create([
            'store_id' => $store->id,
            'notification_type' => $notificationType,
            'channel' => $channel,
            'metadata' => $metadata,
            'sent_at' => now(),
        ]);
    }

    /**
     * Evalúa todas las reglas de notificación para un store.
     * 
     * @return array Array con las notificaciones que deben enviarse
     */
    public static function evaluate(Store $store): array
    {
        $notifications = [];

        // 1. 80% de límite del plan
        $planLimitWarning = self::checkPlanLimitWarning($store);
        if ($planLimitWarning) {
            $notifications[] = $planLimitWarning;
        }

        // 2. SUNAT pendiente > 24 horas
        $sunatPending = self::checkSunatPending($store);
        if ($sunatPending) {
            $notifications[] = $sunatPending;
        }

        // 3. Invoice por vencer (5 días antes)
        $invoiceDue = self::checkInvoiceDue($store);
        if ($invoiceDue) {
            $notifications[] = $invoiceDue;
        }

        // 4. Suscripción past_due
        $subscriptionPastDue = self::checkSubscriptionPastDue($store);
        if ($subscriptionPastDue) {
            $notifications[] = $subscriptionPastDue;
        }

        // 5. Suscripción suspended (crítico)
        $subscriptionSuspended = self::checkSubscriptionSuspended($store);
        if ($subscriptionSuspended) {
            $notifications[] = $subscriptionSuspended;
        }

        return $notifications;
    }

    /**
     * Verifica si el store está usando 80% o más de su límite de plan.
     */
    protected static function checkPlanLimitWarning(Store $store): ?array
    {
        if (self::wasSentToday($store, 'plan_limit_warning')) {
            return null;
        }

        $subscription = $store->subscription;
        if (!$subscription || $subscription->status !== SubscriptionStatus::ACTIVE) {
            return null;
        }

        $metadata = $subscription->metadata ?? [];
        $planSnapshot = $metadata['plan_snapshot'] ?? [];
        $receiptsLimit = $planSnapshot['max_receipts_per_month'] ?? null;

        // Sin límite = ilimitado, no hay warning
        if ($receiptsLimit === null) {
            return null;
        }

        $monthStart = Carbon::now()->startOfMonth();
        $receiptsUsed = OrderReceipt::where('store_id', $store->id)
            ->whereDate('created_at', '>=', $monthStart)
            ->count();

        $percentage = ($receiptsUsed / $receiptsLimit) * 100;

        if ($percentage >= 80 && $percentage < 100) {
            return [
                'type' => 'plan_limit_warning',
                'channel' => 'email',
                'store' => $store,
                'metadata' => [
                    'plan_name' => $planSnapshot['name'] ?? 'Sin plan',
                    'receipts_used' => $receiptsUsed,
                    'receipts_limit' => $receiptsLimit,
                    'percentage' => round($percentage, 1),
                ],
            ];
        }

        return null;
    }

    /**
     * Verifica si hay comprobantes SUNAT pendientes > 24 horas.
     */
    protected static function checkSunatPending(Store $store): ?array
    {
        if (self::wasSentToday($store, 'sunat_pending')) {
            return null;
        }

        $twentyFourHoursAgo = Carbon::now()->subHours(24);

        $pendingCount = OrderReceipt::where('store_id', $store->id)
            ->whereIn('sunat_status', ['pending', 'sent'])
            ->where('created_at', '<=', $twentyFourHoursAgo)
            ->count();

        if ($pendingCount > 0) {
            return [
                'type' => 'sunat_pending',
                'channel' => 'email',
                'store' => $store,
                'metadata' => [
                    'pending_count' => $pendingCount,
                ],
            ];
        }

        return null;
    }

    /**
     * Verifica si hay invoices por vencer (5 días antes).
     */
    protected static function checkInvoiceDue(Store $store): ?array
    {
        if (self::wasSentToday($store, 'invoice_due')) {
            return null;
        }

        $fiveDaysFromNow = Carbon::now()->addDays(5);
        $today = Carbon::today();

        $invoice = SubscriptionInvoice::where('store_id', $store->id)
            ->where('status', 'pending')
            ->whereDate('due_at', '>=', $today)
            ->whereDate('due_at', '<=', $fiveDaysFromNow)
            ->orderBy('due_at', 'asc')
            ->first();

        if ($invoice) {
            return [
                'type' => 'invoice_due',
                'channel' => 'email',
                'store' => $store,
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'amount' => $invoice->amount,
                    'due_at' => $invoice->due_at->toIso8601String(),
                    'days_until_due' => $invoice->due_at->diffInDays(now()),
                ],
            ];
        }

        return null;
    }

    /**
     * Verifica si la suscripción está en past_due.
     */
    protected static function checkSubscriptionPastDue(Store $store): ?array
    {
        if (self::wasSentToday($store, 'subscription_past_due')) {
            return null;
        }

        $subscription = $store->subscription;
        if ($subscription && $subscription->status === SubscriptionStatus::PAST_DUE) {
            return [
                'type' => 'subscription_past_due',
                'channel' => 'email',
                'store' => $store,
                'metadata' => [
                    'subscription_id' => $subscription->id,
                ],
            ];
        }

        return null;
    }

    /**
     * Verifica si la suscripción está suspended (crítico, usar WhatsApp).
     */
    protected static function checkSubscriptionSuspended(Store $store): ?array
    {
        if (self::wasSentToday($store, 'subscription_suspended')) {
            return null;
        }

        $subscription = $store->subscription;
        if ($subscription && $subscription->status === SubscriptionStatus::SUSPENDED) {
            return [
                'type' => 'subscription_suspended',
                'channel' => 'whatsapp', // Crítico, usar WhatsApp
                'store' => $store,
                'metadata' => [
                    'subscription_id' => $subscription->id,
                ],
            ];
        }

        return null;
    }
}

