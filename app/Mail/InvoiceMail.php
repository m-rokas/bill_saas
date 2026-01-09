<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Mail\Mailable;
use Illuminate\Mail\Mailables\Content;
use Illuminate\Mail\Mailables\Envelope;
use Illuminate\Mail\Mailables\Attachment;
use Illuminate\Queue\SerializesModels;
use App\Models\Invoice;
use App\Models\BrandingSetting;
use Barryvdh\DomPDF\Facade\Pdf;

class InvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public Invoice $invoice;
    public ?BrandingSetting $branding;

    public function __construct(Invoice $invoice, ?BrandingSetting $branding)
    {
        $this->invoice = $invoice;
        $this->branding = $branding;
    }

    public function envelope(): Envelope
    {
        $companyName = $this->branding?->company_name ?? 'BillSaaS';

        return new Envelope(
            subject: "Sąskaita {$this->invoice->number} - {$companyName}",
        );
    }

    public function content(): Content
    {
        return new Content(
            view: 'emails.invoice',
        );
    }

    public function attachments(): array
    {
        $template = $this->invoice->pdf_template ?: 'modern';
        $view = view()->exists("pdf.templates.{$template}")
            ? "pdf.templates.{$template}"
            : 'pdf.invoice';

        $pdf = Pdf::loadView($view, [
            'invoice' => $this->invoice,
            'branding' => $this->branding,
        ]);

        return [
            Attachment::fromData(fn() => $pdf->output(), "saskaita-{$this->invoice->number}.pdf")
                ->withMime('application/pdf'),
        ];
    }
}
