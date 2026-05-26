<?php

namespace App\Notifications\Channels;

use Illuminate\Notifications\Notification;
use Illuminate\Support\Facades\Log;

/**
 * WhatsApp Channel (Mock)
 * 
 * Por ahora solo log. Cuando se integre con un servicio real (Twilio, etc.),
 * aquí irá la lógica de envío.
 */
class WhatsAppChannel
{
    /**
     * Send the given notification.
     */
    public function send($notifiable, Notification $notification): void
    {
        $message = method_exists($notification, 'toWhatsApp')
            ? $notification->toWhatsApp($notifiable)
            : 'Notificación sin contenido WhatsApp';

        // Mock: por ahora solo log
        Log::info("WhatsApp notification (mock)", [
            'to' => $notifiable->phone ?? 'N/A',
            'message' => $message,
        ]);

        // TODO: Integrar con servicio real de WhatsApp (Twilio, etc.)
    }
}

