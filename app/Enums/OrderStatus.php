<?php

namespace App\Enums;

/**
 * Estados de orden (CERRADO).
 *
 * ⚠️ No agregar estados sin revisar:
 * - Lógica de transición en servicios
 * - Queries existentes
 * - Frontend/notificaciones
 *
 * Estados NO incluidos por diseño:
 * - EXPIRED: Las órdenes no expiran automáticamente; si no se pagan, quedan PENDING o se cancelan manualmente
 * - ABANDONED: No necesario; PENDING + tiempo es suficiente
 */
enum OrderStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case SHIPPED = 'shipped';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';
    case REFUNDED = 'refunded';
}
