<?php

namespace App\Services\Security;

/**
 * Servicio para ocultar IDs secuenciales y prevenir enumeración.
 * 
 * En producción, considera usar UUIDs o hashids para IDs públicos.
 * Por ahora, este servicio proporciona funciones helper.
 */
class HideSequentialIdsService
{
    /**
     * Genera un hash no reversible para un ID (opcional, no implementado aún).
     * 
     * En el futuro, puede usar hashids o UUIDs en lugar de IDs secuenciales.
     */
    public static function encode(int $id, string $salt = null): string
    {
        // Por ahora retorna el ID como string
        // En producción, implementar hashids o usar UUIDs
        return (string) $id;
    }

    /**
     * Decodifica un hash a ID (opcional, no implementado aún).
     */
    public static function decode(string $hash): ?int
    {
        // Por ahora asume que es un ID numérico
        return is_numeric($hash) ? (int) $hash : null;
    }

    /**
     * Verifica que un ID pertenezca a una tienda (protección multi-tenant).
     */
    public static function verifyOwnership(string $modelClass, $id, int $storeId): bool
    {
        $model = $modelClass::where('id', $id)
            ->where('store_id', $storeId)
            ->first();

        return $model !== null;
    }
}

