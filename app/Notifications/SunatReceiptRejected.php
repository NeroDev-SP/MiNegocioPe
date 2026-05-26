<?php

namespace App\Notifications;

use App\Models\OrderReceipt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SunatReceiptRejected extends Notification
{
    use Queueable;

    public function __construct(
        public OrderReceipt $receipt,
        public string $reason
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
            ->subject('⚠️ Boleta rechazada por SUNAT - MiNegocioPe')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Una boleta fue rechazada por SUNAT.')
            ->line('**Boleta:** ' . ($this->receipt->formatted_number ?? 'N/A'))
            ->line('**Razón:** ' . $this->reason)
            ->action('Ver detalles', url('/panel/receipts'))
            ->error();
    }

    /**
     * Get the WhatsApp message.
     */
    public function toWhatsApp($notifiable): string
    {
        return "⚠️ *MiNegocioPe - Boleta Rechazada por SUNAT*\n\n" .
               "La boleta " . ($this->receipt->formatted_number ?? 'N/A') . " fue rechazada.\n\n" .
               "Razón: " . $this->reason . "\n\n" .
               "Por favor revisa en tu panel y corrige el problema.";
    }
}

