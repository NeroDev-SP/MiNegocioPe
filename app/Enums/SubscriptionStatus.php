<?php

namespace App\Enums;

/**
 * Estados de suscripción.
 *
 * ⚠️ No agregar estados sin revisar:
 * - Lógica de transición en servicios
 * - Queries existentes
 * - Frontend/notificaciones
 */
enum SubscriptionStatus: string
{
    case TRIAL = 'trial';
    case ACTIVE = 'active';
    case PAST_DUE = 'past_due'; // Soft lock: invoice pendiente pero en grace period
    case SUSPENDED = 'suspended'; // Hard lock: invoice pendiente después de grace period
    case CANCELLED = 'cancelled';
    case EXPIRED = 'expired';
}
