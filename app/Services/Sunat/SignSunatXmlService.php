<?php

namespace App\Services\Sunat;

use App\Models\Store;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use RuntimeException;

class SignSunatXmlService
{
    /**
     * Firma un XML UBL con certificado digital (.pfx) usando greenter/greenter.
     * 
     * REQUISITO: composer require greenter/greenter
     * 
     * En desarrollo (local), retorna XML sin firmar.
     * En producción, requiere certificado y greenter instalado.
     */
    public static function sign(string $xml, Store $store): string
    {
        // Ruta del certificado (configurable por store)
        $certificatePath = Storage::disk('local')->path("certificates/store_{$store->id}/certificate.pfx");
        $certificatePassword = $store->sunat_certificate_password ?? config('sunat.default_certificate_password', '');

        // En desarrollo, retornar XML sin firmar
        if (config('app.env') === 'local' || config('sunat.environment') === 'local') {
            Log::warning('XML SUNAT sin firma (modo desarrollo)', ['store_id' => $store->id]);
            return $xml;
        }

        // Verificar que greenter esté instalado
        if (!class_exists(\Greenter\See::class)) {
            throw new RuntimeException(
                'Librería greenter/greenter no instalada. Ejecuta: composer require greenter/greenter'
            );
        }

        if (!file_exists($certificatePath)) {
            throw new RuntimeException(
                "Certificado no encontrado para la tienda {$store->id}. " .
                "Coloca el certificado en: {$certificatePath}"
            );
        }

        if (empty($certificatePassword)) {
            throw new RuntimeException('Contraseña del certificado no configurada.');
        }

        try {
            // Usar greenter para firma
            $see = new \Greenter\See();
            $see->setCertificate(file_get_contents($certificatePath));
            
            // Credenciales: RUC + Usuario SOL (configurable)
            $ruc = $store->ruc;
            $solUser = config('sunat.sol_user', 'MODDATOS'); // Usuario SOL por defecto
            $see->setCredentials($ruc . $solUser, $certificatePassword);

            // Firmar XML
            $signedXml = $see->signXml($xml);

            Log::info('XML firmado exitosamente', [
                'store_id' => $store->id,
                'ruc' => $ruc,
            ]);

            return $signedXml;
        } catch (\Exception $e) {
            Log::error('Error al firmar XML', [
                'store_id' => $store->id,
                'error' => $e->getMessage(),
            ]);

            throw new RuntimeException('Error al firmar XML: ' . $e->getMessage());
        }
    }
}

