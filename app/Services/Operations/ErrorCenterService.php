<?php

namespace App\Services\Operations;

use App\Models\ActivityLog;
use App\Models\OrderReceipt;
use App\Models\Store;
use Illuminate\Support\Collection;

class ErrorCenterService
{
    /**
     * Obtiene todos los errores operativos de una tienda.
     * Solo para owner.
     */
    public static function getErrors(Store $store): array
    {
        $errors = [];

        // 1. Envíos fallidos (WhatsApp + Email fallaron)
        $failedDeliveries = ActivityLog::where('store_id', $store->id)
            ->where('action', 'receipt_delivery_failed')
            ->where('subject_type', \App\Models\OrderReceipt::class)
            ->whereNotNull('subject_id')
            ->with('subject')
            ->latest()
            ->get()
            ->filter(function ($log) {
                // Filtrar solo si el subject existe y no está resuelto
                return $log->subject && !($log->metadata['resolved'] ?? false);
            })
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'type' => 'delivery_failed',
                    'title' => 'Entrega de boleta falló',
                    'description' => 'WhatsApp y Email fallaron al intentar entregar la boleta',
                    'receipt_id' => $log->subject_id,
                    'receipt' => $log->subject,
                    'metadata' => $log->metadata,
                    'created_at' => $log->created_at,
                    'resolved' => $log->metadata['resolved'] ?? false,
                ];
            });

        $errors['failed_deliveries'] = $failedDeliveries;

        // 2. SUNAT rechazados (verificar si hay logs de resolución)
        $sunatRejected = OrderReceipt::where('store_id', $store->id)
            ->where('sunat_status', 'rejected')
            ->latest()
            ->get()
            ->filter(function ($receipt) {
                // Verificar si hay log de resolución
                $resolvedLog = ActivityLog::where('store_id', $receipt->store_id)
                    ->where('subject_type', OrderReceipt::class)
                    ->where('subject_id', $receipt->id)
                    ->where('action', 'sunat_error_resolved')
                    ->exists();
                return !$resolvedLog;
            })
            ->map(function ($receipt) {
                return [
                    'id' => $receipt->id,
                    'type' => 'sunat_rejected',
                    'title' => 'Boleta rechazada por SUNAT',
                    'description' => $receipt->sunat_error ?? 'Boleta rechazada por SUNAT',
                    'receipt_id' => $receipt->id,
                    'receipt' => $receipt,
                    'error' => $receipt->sunat_error,
                    'created_at' => $receipt->created_at,
                    'resolved' => false,
                ];
            });

        $errors['sunat_rejected'] = $sunatRejected;

        // 3. WhatsApp fallidos (solo WhatsApp, Email puede haber funcionado)
        $whatsappFailed = ActivityLog::where('store_id', $store->id)
            ->where('action', 'receipt_delivery_whatsapp_failed')
            ->where('subject_type', \App\Models\OrderReceipt::class)
            ->whereNotNull('subject_id')
            ->with('subject')
            ->latest()
            ->take(20) // Limitar para no saturar
            ->get()
            ->filter(function ($log) {
                return $log->subject; // Solo si existe
            })
            ->filter(function ($log) {
                // Solo si Email también falló o no se intentó
                $metadata = $log->metadata ?? [];
                $emailFailed = $metadata['email_failed'] ?? false;
                
                // Si Email no falló, no es error crítico (ya se entregó por Email)
                if (!$emailFailed) {
                    return false;
                }
                
                return !($metadata['resolved'] ?? false);
            })
            ->map(function ($log) {
                return [
                    'id' => $log->id,
                    'type' => 'whatsapp_failed',
                    'title' => 'WhatsApp falló al enviar boleta',
                    'description' => 'Error al enviar boleta por WhatsApp',
                    'receipt_id' => $log->subject_id,
                    'receipt' => $log->subject,
                    'metadata' => $log->metadata,
                    'created_at' => $log->created_at,
                    'resolved' => $log->metadata['resolved'] ?? false,
                ];
            });

        $errors['whatsapp_failed'] = $whatsappFailed;

        return $errors;
    }

    /**
     * Marca un error como resuelto.
     */
    public static function markResolved(Store $store, string $type, int $id): void
    {
        if ($type === 'sunat_rejected') {
            $receipt = OrderReceipt::where('store_id', $store->id)->findOrFail($id);
            // OrderReceipt no tiene metadata, usamos un campo JSON dedicado si existe
            // Por ahora, solo marcamos en logs de actividad
            \App\Services\LogActivityService::log(
                store: $store,
                action: 'sunat_error_resolved',
                subject: $receipt,
                user: auth()->user(),
                metadata: ['resolved_at' => now()->toIso8601String()]
            );
        } else {
            // Para ActivityLog
            $log = ActivityLog::where('store_id', $store->id)->findOrFail($id);
            $metadata = $log->metadata ?? [];
            $metadata['resolved'] = true;
            $metadata['resolved_at'] = now()->toIso8601String();
            $log->update(['metadata' => $metadata]);
        }
    }
}

