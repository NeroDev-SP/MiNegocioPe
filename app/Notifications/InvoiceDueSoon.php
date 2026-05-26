<?php

namespace App\Notifications;

use App\Models\SubscriptionInvoice;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Notifications\Notification;

class InvoiceDueSoon extends Notification
{
    use Queueable;

    public function __construct(
        public SubscriptionInvoice $invoice,
        public int $daysUntilDue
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
            ->subject('Tu factura vence en ' . $this->daysUntilDue . ' días - MiNegocioPe')
            ->greeting('Hola ' . $notifiable->name . ',')
            ->line('Tu factura de suscripción vence en **' . $this->daysUntilDue . ' días**.')
            ->line('**Monto:** S/ ' . number_format($this->invoice->amount, 2))
            ->line('**Vence:** ' . $this->invoice->due_at->format('d/m/Y'))
            ->action('Pagar ahora', url('/panel/billing/invoices/' . $this->invoice->id))
            ->line('Gracias por usar MiNegocioPe!');
    }
}

