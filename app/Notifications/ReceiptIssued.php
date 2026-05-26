<?php

namespace App\Notifications;

use App\Models\OrderReceipt;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class ReceiptIssued extends Notification
{
    use Queueable;

    public function __construct(
        public OrderReceipt $receipt
    ) {}

    /**
     * Get the notification's delivery channels.
     */
    public function via($notifiable): array
    {
        return ['mail'];
    }

    /**
     * Get the mail representation of the notification.
     */
    public function toMail($notifiable): MailMessage
    {
        return (new MailMessage)
            ->subject('Boleta emitida correctamente - MiNegocioPe')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Se ha emitido una nueva boleta.')
            ->line('**Boleta:** ' . ($this->receipt->formatted_number ?? 'N/A'))
            ->line('**Monto:** S/ ' . number_format($this->receipt->total, 2))
            ->action('Ver boleta', url('/panel/receipts'))
            ->line('Gracias por usar MiNegocioPe!');
    }
}

