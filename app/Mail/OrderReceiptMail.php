<?php

namespace App\Mail;

use App\Models\OrderReceipt;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class OrderReceiptMail extends Mailable
{
    use Queueable, SerializesModels;

    public function __construct(
        public OrderReceipt $receipt
    ) {}

    /**
     * Get the message envelope.
     */
    public function envelope(): Envelope
    {
        $storeName = $this->receipt->store->business_name ?? $this->receipt->store->name;
        $receiptNumber = $this->receipt->formatted_number;

        return new Envelope(
            subject: "Tu boleta {$receiptNumber} - {$storeName}",
        );
    }

    /**
     * Get the message content definition.
     */
    public function content(): Content
    {
        return new Content(
            view: 'emails.order_receipt',
            with: [
                'receipt' => $this->receipt,
                'store' => $this->receipt->store,
                'customer' => $this->receipt->customer_snapshot,
            ],
        );
    }

    /**
     * Get the attachments for the message.
     */
    public function attachments(): array
    {
        $pdfPath = sprintf(
            'receipts/store_%d/boleta_%d.pdf',
            $this->receipt->store_id,
            $this->receipt->number
        );

        if (!Storage::disk('local')->exists($pdfPath)) {
            return [];
        }

        return [
            Attachment::fromStorageDisk('local', $pdfPath)
                ->as("boleta_{$this->receipt->formatted_number}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}

