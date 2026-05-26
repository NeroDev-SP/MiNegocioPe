<?php

namespace App\Notifications;

use App\Models\Subscription;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionSuspended extends Notification
{
    use Queueable;

    public function __construct(
        public Subscription $subscription
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail', \App\Notifications\Channels\WhatsAppChannel::class];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('⚠️ Tu suscripción ha sido suspendida - MiNegocioPe')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Tu suscripción ha sido suspendida debido a pagos pendientes.')
            ->line('**Para reactivar tu cuenta:**')
            ->line('1. Ve a Facturación en tu panel')
            ->line('2. Paga las facturas pendientes')
            ->line('3. Tu cuenta se reactivará automáticamente')
            ->action('Ver facturas', url('/panel/billing/invoices'))
            ->error();
    }

    /**
     * Get the WhatsApp message.
     */
    public function toWhatsApp($notifiable): string
    {
        return "⚠️ *MiNegocioPe - Suscripción Suspendida*\n\n" .
               "Tu suscripción ha sido suspendida por pagos pendientes.\n\n" .
               "Para reactivar:\n" .
               "1. Ve a Facturación en tu panel\n" .
               "2. Paga las facturas pendientes\n\n" .
               "Tu cuenta se reactivará automáticamente al confirmar el pago.";
    }
}

