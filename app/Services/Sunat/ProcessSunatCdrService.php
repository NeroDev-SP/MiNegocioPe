<?php

namespace App\Services\Sunat;

use App\Models\OrderReceipt;
use App\Services\LogActivityService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Carbon\Carbon;

class ProcessSunatCdrService
{
    /**
     * Procesa el CDR (Constancia de Recepción) de SUNAT desde Nubefact.
     * 
     * Actualiza el estado del receipt según la respuesta de SUNAT.
     * 
     * Nubefact puede devolver CDR inmediato o vía webhook/polling.
     */
    public static function process(OrderReceipt $receipt, array $cdrData): void
    {
        // Formato Nubefact
        $aceptadaPorSunat = $cdrData['aceptada_por_sunat'] ?? false;
        $codigoHash = $cdrData['codigo_hash'] ?? $cdrData['hash'] ?? null;
        $sunatDescription = $cdrData['sunat_description'] ?? $cdrData['mensaje'] ?? $cdrData['statusDescription'] ?? '';
        $enlaces = $cdrData['enlaces'] ?? [];
        $cdrXml = $cdrData['cdr_xml'] ?? null;
        $cdrXmlLink = $enlaces['cdr'] ?? $enlaces['xml'] ?? null;

        // Si viene en formato estándar UBL (de webhook directo)
        $statusCode = $cdrData['statusCode'] ?? null;
        $statusDescription = $cdrData['statusDescription'] ?? $sunatDescription;

        // Determinar código de estado
        if ($aceptadaPorSunat) {
            $statusCode = '0'; // 0 = Aceptado
        } elseif ($statusCode === null && !$aceptadaPorSunat && !empty($sunatDescription)) {
            // Si fue rechazado pero no tenemos código, intentar parsear del mensaje
            $statusCode = $cdrData['codigo_error'] ?? '9999'; // Código genérico si no hay
        }

        if (!$statusCode && !$aceptadaPorSunat) {
            throw new RuntimeException('CDR sin código de estado ni indicador de aceptación.');
        }

        DB::transaction(function () use ($receipt, $statusCode, $statusDescription, $codigoHash, $cdrXml, $cdrXmlLink, $aceptadaPorSunat) {
            // Determinar si fue aceptado
            $isAccepted = ($statusCode === '0' || $statusCode === 0) || $aceptadaPorSunat;
            
            // Código 0 o aceptada_por_sunat = true = Aceptado
            if ($isAccepted) {
                // Guardar CDR XML si está disponible
                $cdrPath = null;
                if ($cdrXml) {
                    $cdrPath = sprintf(
                        'sunat/cdr/store_%d/boleta_%d_cdr.xml',
                        $receipt->store_id,
                        $receipt->number
                    );
                    Storage::disk('local')->put($cdrPath, $cdrXml);
                } elseif ($cdrXmlLink) {
                    // Si solo tenemos link, guardar la referencia
                    $cdrPath = $cdrXmlLink;
                }

                $receipt->update([
                    'sunat_status' => 'accepted',
                    'sunat_cdr_path' => $cdrPath,
                    'sunat_accepted_at' => Carbon::now(),
                    'sunat_response' => array_merge(
                        $receipt->sunat_response ?? [],
                        [
                            'cdr_status_code' => $statusCode ?? '0',
                            'cdr_status_description' => $statusDescription,
                            'cdr_hash' => $codigoHash,
                            'cdr_processed_at' => Carbon::now()->toIso8601String(),
                            'nubefact_response' => true,
                        ]
                    ),
                ]);

                // Auditoría
                LogActivityService::log(
                    store: $receipt->store,
                    action: 'sunat_receipt_accepted',
                    subject: $receipt,
                    user: null,
                    metadata: [
                        'status_code' => $statusCode ?? '0',
                        'description' => $statusDescription,
                        'hash' => $codigoHash,
                    ]
                );
            } else {
                // Rechazado
                $errorMessage = $statusCode 
                    ? "Código {$statusCode}: {$statusDescription}" 
                    : $statusDescription;

                $receipt->update([
                    'sunat_status' => 'rejected',
                    'sunat_error' => $errorMessage,
                    'sunat_response' => array_merge(
                        $receipt->sunat_response ?? [],
                        [
                            'cdr_status_code' => $statusCode ?? '9999',
                            'cdr_status_description' => $statusDescription,
                            'cdr_hash' => $codigoHash,
                            'cdr_processed_at' => Carbon::now()->toIso8601String(),
                            'nubefact_response' => true,
                        ]
                    ),
                ]);

                // Auditoría
                LogActivityService::log(
                    store: $receipt->store,
                    action: 'sunat_receipt_rejected',
                    subject: $receipt,
                    user: null,
                    metadata: [
                        'status_code' => $statusCode ?? '9999',
                        'description' => $statusDescription,
                    ]
                );

                // Enviar notificación de boleta rechazada
                $reason = $errorMessage;
                \App\Services\Notifications\SendNotificationService::sendSunatReceiptRejected(
                    $receipt->store,
                    $receipt,
                    $reason
                );
            }
        });
    }
}

