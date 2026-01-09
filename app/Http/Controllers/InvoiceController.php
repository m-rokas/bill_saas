<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Mail\InvoiceMail;
use Illuminate\Support\Facades\Mail;

class InvoiceController extends Controller
{
    public function sendEmail(Invoice $invoice)
    {
        $invoice->load(['client', 'lineItems', 'user.brandingSetting']);

        if (!$invoice->client->email) {
            return back()->with('error', 'Klientas neturi el. pašto adreso.');
        }

        $branding = $invoice->user->brandingSetting;
        $fromEmail = $branding?->email ?? config('mail.from.address');
        $fromName = $branding?->company_name ?? $invoice->user->name;

        Mail::to($invoice->client->email)->send(new InvoiceMail($invoice, $branding));

        $invoice->markAsSent();

        return back()->with('message', 'Sąskaita išsiųsta el. paštu klientui.');
    }
}
