<?php

namespace App\Enums;

/**
 * Tipos de negocio predefinidos para MiNegocioPe
 *
 * Cada tipo tiene imágenes por defecto asociadas en storage/app/public/defaults/{value}/
 * - hero.jpg (1200x400px)
 * - card.jpg (400x300px)
 * - product.jpg (300x300px)
 */
enum BusinessType: string
{
    case FOOD = 'food';
    case CLOTHING = 'clothing';
    case FOOTWEAR = 'footwear';
    case HARDWARE = 'hardware';
    case SERVICES = 'services';
    case GENERAL = 'general';

    /**
     * Obtiene el nombre legible del tipo de negocio
     */
    public function label(): string
    {
        return match ($this) {
            self::FOOD => 'Restaurantes y Comida',
            self::CLOTHING => 'Ropa y Textiles',
            self::FOOTWEAR => 'Calzado y Accesorios',
            self::HARDWARE => 'Ferretería y Herramientas',
            self::SERVICES => 'Servicios Profesionales',
            self::GENERAL => 'General y Otros',
        };
    }

    /**
     * Obtiene la descripción del tipo de negocio
     */
    public function description(): string
    {
        return match ($this) {
            self::FOOD => 'Restaurantes, comida rápida, delivery, repostería',
            self::CLOTHING => 'Ropa, textiles, accesorios de vestir',
            self::FOOTWEAR => 'Zapatos, zapatillas, sandálidas, accesorios',
            self::HARDWARE => 'Herramientas, materiales de construcción, ferretería',
            self::SERVICES => 'Servicios profesionales, consultorías, reparaciones',
            self::GENERAL => 'Productos variados, misceláneos, multi-categoría',
        };
    }

    /**
     * Obtiene la URL del hero por defecto para este tipo de negocio
     */
    public function getDefaultHeroUrl(): string
    {
        return asset('storage/defaults/' . $this->value . '/hero.jpg');
    }

    /**
     * Obtiene la URL de la card por defecto para este tipo de negocio
     */
    public function getDefaultCardUrl(): string
    {
        return asset('storage/defaults/' . $this->value . '/card.jpg');
    }

    /**
     * Obtiene la URL del placeholder de producto por defecto
     */
    public function getDefaultProductPlaceholderUrl(): string
    {
        return asset('storage/defaults/' . $this->value . '/product.jpg');
    }

    /**
     * Obtiene todas las opciones disponibles para selects
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn(self $type) => [$type->value => $type->label()])
            ->toArray();
    }

    /**
     * Verifica si un valor es válido para este enum
     */
    public static function isValid(string $value): bool
    {
        return in_array($value, array_column(self::cases(), 'value'));
    }
}
