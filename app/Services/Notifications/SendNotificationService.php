<?php

namespace App\Services\Notifications;

use App\Models\NotificationSent;
use App\Models\Store;
use App\Models\User;
use App\Notifications\InvoiceDueSoon;
use App\Notifications\ReceiptIssued;
use App\Notifications\SubscriptionInvoiceCreated;
use App\Notifications\SubscriptionSuspended;
use App\Notifications\SunatReceiptRejected;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

/**
 * Send Notification Service
 * 
 * Servicio centralizado para enviar notificaciones.
 * Maneja tanto notificaciones inmediatas como las proactivas del job.
 */
class SendNotificationService
{
    /**
     * Envía una notificación de factura creada.
     */
    public static function sendInvoiceCreated(Store $store, $invoice): void
    {
        $owner = self::getOwner($store);
        if (!$owner) {
            return;
        }

        try {
            $owner->notify(new SubscriptionInvoiceCreated($invoice));
            
            // Registrar en notifications_sent
            NotificationSent::create([
                'store_id' => $store->id,
                'notification_type' => 'invoice_created',
                'channel' => 'email',
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'amount' => $invoice->amount,
                ],
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Error al enviar notificación de factura creada: " . $e->getMessage());
        }
    }

    /**
     * Envía una notificación de factura por vencer.
     */
    public static function sendInvoiceDueSoon(Store $store, $invoice, int $daysUntilDue): void
    {
        $owner = self::getOwner($store);
        if (!$owner) {
            return;
        }

        try {
            $owner->notify(new InvoiceDueSoon($invoice, $daysUntilDue));
            
            NotificationSent::create([
                'store_id' => $store->id,
                'notification_type' => 'invoice_due',
                'channel' => 'email',
                'metadata' => [
                    'invoice_id' => $invoice->id,
                    'days_until_due' => $daysUntilDue,
                ],
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Error al enviar notificación de factura por vencer: " . $e->getMessage());
        }
    }

    /**
     * Envía una notificación de suscripción suspendida.
     */
    public static function sendSubscriptionSuspended(Store $store, $subscription): void
    {
        $owner = self::getOwner($store);
        if (!$owner) {
            return;
        }

        try {
            $owner->notify(new SubscriptionSuspended($subscription));
            
            NotificationSent::create([
                'store_id' => $store->id,
                'notification_type' => 'subscription_suspended',
                'channel' => 'email',
                'metadata' => [
                    'subscription_id' => $subscription->id,
                ],
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Error al enviar notificación de suscripción suspendida: " . $e->getMessage());
        }
    }

    /**
     * Envía una notificación de boleta emitida.
     */
    public static function sendReceiptIssued(Store $store, $receipt): void
    {
        $owner = self::getOwner($store);
        if (!$owner) {
            return;
        }

        try {
            $owner->notify(new ReceiptIssued($receipt));
            
            NotificationSent::create([
                'store_id' => $store->id,
                'notification_type' => 'receipt_issued',
                'channel' => 'email',
                'metadata' => [
                    'receipt_id' => $receipt->id,
                ],
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Error al enviar notificación de boleta emitida: " . $e->getMessage());
        }
    }

    /**
     * Envía una notificación de boleta rechazada por SUNAT.
     */
    public static function sendSunatReceiptRejected(Store $store, $receipt, string $reason): void
    {
        $owner = self::getOwner($store);
        if (!$owner) {
            return;
        }

        try {
            $owner->notify(new SunatReceiptRejected($receipt, $reason));
            
            NotificationSent::create([
                'store_id' => $store->id,
                'notification_type' => 'sunat_rejected',
                'channel' => 'email',
                'metadata' => [
                    'receipt_id' => $receipt->id,
                    'reason' => $reason,
                ],
                'sent_at' => now(),
            ]);
        } catch (\Exception $e) {
            Log::error("Error al enviar notificación de boleta rechazada: " . $e->getMessage());
        }
    }

    /**
     * Obtiene el owner de la tienda.
     */
    protected static function getOwner(Store $store): ?User
    {
        return $store->users()->where('role', 'owner')->first();
    }
}

