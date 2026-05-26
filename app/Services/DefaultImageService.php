<?php

namespace App\Services;

use App\Enums\BusinessType;
use Illuminate\Support\Facades\Storage;

/**
 * Servicio para manejo de imágenes por defecto del sistema
 *
 * ⚠️ REGLA CRÍTICA: Las imágenes por defecto NO se obtienen de internet.
 * Deben existir físicamente en storage/app/public/defaults.
 * El sistema SOLO referencia rutas locales mediante Storage::url().
 */
class DefaultImageService
{
    /**
     * Obtiene la URL del hero por defecto según el tipo de negocio
     *
     * @param BusinessType $businessType Tipo de negocio
     * @return string URL local del hero por defecto
     */
    public static function getDefaultHeroUrl(BusinessType $businessType): string
    {
        $path = "defaults/{$businessType->value}/hero.jpg";

        // Verificar si existe físicamente
        if (!Storage::disk('public')->exists($path)) {
            // Fallback al general si no existe el específico
            $fallbackPath = "defaults/general/hero.jpg";
            return Storage::disk('public')->exists($fallbackPath)
                ? Storage::url($fallbackPath)
                : self::getFallbackImageUrl('hero');
        }

        return Storage::url($path);
    }

    /**
     * Obtiene la URL de la card por defecto según el tipo de negocio
     *
     * @param BusinessType $businessType Tipo de negocio
     * @return string URL local de la card por defecto
     */
    public static function getDefaultCardUrl(BusinessType $businessType): string
    {
        $path = "defaults/{$businessType->value}/card.jpg";

        if (!Storage::disk('public')->exists($path)) {
            $fallbackPath = "defaults/general/card.jpg";
            return Storage::disk('public')->exists($fallbackPath)
                ? Storage::url($fallbackPath)
                : self::getFallbackImageUrl('card');
        }

        return Storage::url($path);
    }

    /**
     * Obtiene la URL del placeholder de producto según el tipo de negocio
     *
     * @param BusinessType $businessType Tipo de negocio
     * @return string URL local del placeholder de producto
     */
    public static function getDefaultProductPlaceholderUrl(BusinessType $businessType): string
    {
        $path = "defaults/{$businessType->value}/product.jpg";

        if (!Storage::disk('public')->exists($path)) {
            $fallbackPath = "defaults/general/product.jpg";
            return Storage::disk('public')->exists($fallbackPath)
                ? Storage::url($fallbackPath)
                : self::getFallbackImageUrl('product');
        }

        return Storage::url($path);
    }

    /**
     * Obtiene la URL de imagen para una tienda considerando fallbacks
     *
     * @param \App\Models\Store $store Tienda
     * @param string $type Tipo de imagen (hero|card|product)
     * @param string|null $customImagePath Ruta de imagen personalizada (si existe)
     * @return string URL de la imagen final
     */
    public static function getStoreImageUrl($store, string $type, ?string $customImagePath = null): string
    {
        // Si hay imagen personalizada subida por el vendedor
        if ($customImagePath && Storage::disk('public')->exists($customImagePath)) {
            return Storage::url($customImagePath);
        }

        // Obtener BusinessType del store
        $businessType = $store->business_type ? BusinessType::from($store->business_type) : BusinessType::GENERAL;

        // Usar imagen por defecto según el tipo
        return match ($type) {
            'hero' => self::getDefaultHeroUrl($businessType),
            'card' => self::getDefaultCardUrl($businessType),
            'product' => self::getDefaultProductPlaceholderUrl($businessType),
            default => self::getFallbackImageUrl($type),
        };
    }

    /**
     * Verifica si existen todas las imágenes por defecto para un tipo de negocio
     *
     * @param BusinessType $businessType Tipo de negocio a verificar
     * @return array Status de cada imagen requerida
     */
    public static function validateDefaultImages(BusinessType $businessType): array
    {
        $basePath = "defaults/{$businessType->value}";

        return [
            'hero' => Storage::disk('public')->exists("{$basePath}/hero.jpg"),
            'card' => Storage::disk('public')->exists("{$basePath}/card.jpg"),
            'product' => Storage::disk('public')->exists("{$basePath}/product.jpg"),
        ];
    }

    /**
     * Obtiene estadísticas globales de imágenes por defecto
     *
     * @return array Estadísticas de todas las imágenes requeridas
     */
    public static function getSystemImageStats(): array
    {
        $stats = [
            'total_required' => 0,
            'total_existing' => 0,
            'by_business_type' => [],
        ];

        foreach (BusinessType::cases() as $businessType) {
            $validation = self::validateDefaultImages($businessType);

            $existing = array_sum($validation);
            $required = count($validation);

            $stats['by_business_type'][$businessType->value] = [
                'label' => $businessType->label(),
                'required' => $required,
                'existing' => $existing,
                'missing' => $required - $existing,
                'complete' => $existing === $required,
                'details' => $validation,
            ];

            $stats['total_required'] += $required;
            $stats['total_existing'] += $existing;
        }

        $stats['total_missing'] = $stats['total_required'] - $stats['total_existing'];
        $stats['completion_percentage'] = $stats['total_required'] > 0
            ? round(($stats['total_existing'] / $stats['total_required']) * 100, 1)
            : 0;

        return $stats;
    }

    /**
     * Imagen de emergencia cuando no hay ninguna disponible
     * Genera un data URI con un placeholder simple
     *
     * @param string $type Tipo de imagen (para dimensiones)
     * @return string Data URI de imagen de emergencia
     */
    private static function getFallbackImageUrl(string $type): string
    {
        // Dimensiones según el tipo
        $dimensions = match ($type) {
            'hero' => ['width' => 1200, 'height' => 400],
            'card' => ['width' => 400, 'height' => 300],
            'product' => ['width' => 300, 'height' => 300],
            default => ['width' => 300, 'height' => 300],
        };

        // Generar un SVG simple como placeholder
        $svg = "<svg xmlns='http://www.w3.org/2000/svg' width='{$dimensions['width']}' height='{$dimensions['height']}' viewBox='0 0 {$dimensions['width']} {$dimensions['height']}'>" .
               "<rect width='100%' height='100%' fill='#f3f4f6'/>" .
               "<text x='50%' y='50%' font-family='Arial, sans-serif' font-size='14' fill='#9ca3af' text-anchor='middle' dy='0.3em'>Sin imagen</text>" .
               "</svg>";

        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }
}
