<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Models\Proposal;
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

    public function showProposal($uuid)
    {
        $proposal = Proposal::where('uuid', $uuid)
            ->with(['client', 'lineItems', 'user.brandingSetting'])
            ->firstOrFail();

        return view('portal.proposal', compact('proposal'));
    }

    public function downloadProposalPdf($uuid)
    {
        $proposal = Proposal::where('uuid', $uuid)
            ->with(['client', 'lineItems', 'user.brandingSetting'])
            ->firstOrFail();

        $template = $proposal->pdf_template ?: 'modern';
        $view = "pdf.proposal.{$template}";

        // Fallback to invoice template if proposal template doesn't exist
        if (!view()->exists($view)) {
            $view = view()->exists("pdf.templates.{$template}")
                ? "pdf.templates.{$template}"
                : "pdf.templates.modern";

            // Use invoice variable for backward compatibility with invoice templates
            $pdf = Pdf::loadView($view, [
                'invoice' => $proposal,
                'branding' => $proposal->user->brandingSetting,
                'isProposal' => true,
            ]);
        } else {
            // Use proposal variable for new proposal templates
            $pdf = Pdf::loadView($view, [
                'proposal' => $proposal,
                'branding' => $proposal->user->brandingSetting,
            ]);
        }

        return $pdf->download('pasiulymas-' . $proposal->number . '.pdf');
    }
}
