<?php

namespace App\Notifications;

use App\Models\SubscriptionInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class SubscriptionInvoiceCreated extends Notification
{
    use Queueable;

    public function __construct(
        public SubscriptionInvoice $invoice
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
            ->subject('Nueva factura de suscripción - MiNegocioPe')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Se ha generado una nueva factura de suscripción.')
            ->line('**Monto:** S/ ' . number_format($this->invoice->amount, 2))
            ->line('**Período:** ' . $this->invoice->period_label)
            ->line('**Vence:** ' . $this->invoice->due_at->format('d/m/Y'))
            ->action('Ver factura', url('/panel/billing/invoices/' . $this->invoice->id))
            ->line('Gracias por usar MiNegocioPe!');
    }
}

