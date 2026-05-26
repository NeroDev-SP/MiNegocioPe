<?php

namespace App\Enums;

/**
 * Estados de pago (CERRADO).
 *
 * ⚠️ No agregar estados sin revisar:
 * - Lógica de transición en servicios
 * - Queries existentes
 * - Frontend/notificaciones
 *
 * Estados NO incluidos por diseño:
 * - EXPIRED: No existe; los pagos fallan o se cancelan, no expiran
 */
enum PaymentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';
}
