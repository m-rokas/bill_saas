<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Queue\SerializesModels;
use App\Models\Invoice;

class InvoiceReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;
    public string $reminderType;
    public $branding;

    public function __construct(Invoice $invoice, string $type = 'overdue')
    {
        $this->invoice = $invoice;
        $this->reminderType = $type;
        $this->branding = $invoice->user->brandingSetting;
    }

    public function envelope(): Envelope
    {
        $subject = $this->reminderType === 'overdue'
            ? "⚠️ Priminimas: Sąskaita {$this->invoice->number} vėluoja"
            : "⏰ Priminimas: Sąskaita {$this->invoice->number} greitai turi būti apmokėta";

        return new Envelope(subject: $subject);
    }

    public function content(): Content
    {
        return new Content(view: 'emails.reminder');
    }
}
