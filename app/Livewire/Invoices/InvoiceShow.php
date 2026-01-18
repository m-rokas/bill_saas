<?php

namespace App\Livewire\Invoices;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

#[Layout('components.layouts.app')]
class InvoiceShow extends Component
{
    public Invoice $invoice;
    public string $selectedTemplate = 'modern';

    public array $templates = [
        'modern' => 'Modernus',
        'minimal' => 'Minimalus',
        'corporate' => 'Korporatyvinis',
    ];

    public function mount(Invoice $invoice)
    {
        // Check ownership
        if ($invoice->user_id !== auth()->id()) {
            abort(403, 'Neturite prieigos prie šios sąskaitos.');
        }

        $this->invoice = $invoice->load(['client', 'lineItems']);
        $this->selectedTemplate = $invoice->pdf_template ?? 'modern';
    }

    public function changeTemplate($template)
    {
        $this->selectedTemplate = $template;
        $this->invoice->update(['pdf_template' => $template]);
        session()->flash('message', 'Šablonas pakeistas.');
    }

    public function markAsPaid()
    {
        $this->invoice->markAsPaid();
        session()->flash('message', 'Sąskaita pažymėta kaip apmokėta.');
    }

    public function markAsSent()
    {
        $this->invoice->markAsSent();
        session()->flash('message', 'Sąskaita pažymėta kaip išsiųsta.');
    }

    public function downloadPdf()
    {
        $templateView = 'pdf.templates.' . $this->selectedTemplate;

        // Fallback to main template if specific doesn't exist
        if (!view()->exists($templateView)) {
            $templateView = 'pdf.invoice';
        }

        $pdf = Pdf::loadView($templateView, [
            'invoice' => $this->invoice,
            'branding' => auth()->user()->brandingSetting,
        ]);

        return response()->streamDownload(function () use ($pdf) {
            echo $pdf->output();
        }, 'saskaita-' . $this->invoice->number . '.pdf');
    }

    public function render()
    {
        return view('livewire.invoices.invoice-show', [
            'title' => 'Sąskaita ' . $this->invoice->number,
        ]);
    }
}
