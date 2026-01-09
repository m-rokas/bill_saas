<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use Barryvdh\DomPDF\Facade\Pdf;

class PortalController extends Controller
{
    public function showInvoice($uuid)
    {
        $invoice = Invoice::where('uuid', $uuid)
            ->with(['client', 'lineItems', 'user.brandingSetting'])
            ->firstOrFail();

        return view('portal.invoice', compact('invoice'));
    }

    public function downloadPdf($uuid)
    {
        $invoice = Invoice::where('uuid', $uuid)
            ->with(['client', 'lineItems', 'user.brandingSetting'])
            ->firstOrFail();

        $template = $invoice->pdf_template ?: 'modern';
        $view = view()->exists("pdf.templates.{$template}")
            ? "pdf.templates.{$template}"
            : 'pdf.invoice'; // Fallback to original if specific template not found

        $pdf = Pdf::loadView($view, [
            'invoice' => $invoice,
            'branding' => $invoice->user->brandingSetting,
        ]);

        return $pdf->download('saskaita-' . $invoice->number . '.pdf');
    }
}
