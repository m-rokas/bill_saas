<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Invoice;
use App\Mail\InvoiceReminderMail;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class SendInvoiceReminders extends Command
{
    protected $signature = 'invoices:send-reminders';
    protected $description = 'Send reminder emails for overdue and due soon invoices';

    public function handle()
    {
        // Get overdue invoices (not notified in last 3 days)
        $overdueInvoices = Invoice::where('status', 'sent')
            ->where('due_date', '<', Carbon::now())
            ->where(function ($q) {
                $q->whereNull('last_reminder_at')
                    ->orWhere('last_reminder_at', '<', Carbon::now()->subDays(3));
            })
            ->with(['client', 'user.brandingSetting'])
            ->get();

        foreach ($overdueInvoices as $invoice) {
            $this->sendReminder($invoice, 'overdue');
        }

        // Get invoices due in 3 days (not yet reminded)
        $dueSoonInvoices = Invoice::where('status', 'sent')
            ->whereBetween('due_date', [Carbon::now(), Carbon::now()->addDays(3)])
            ->whereNull('last_reminder_at')
            ->with(['client', 'user.brandingSetting'])
            ->get();

        foreach ($dueSoonInvoices as $invoice) {
            $this->sendReminder($invoice, 'due_soon');
        }

        $this->info("Sent " . count($overdueInvoices) . " overdue reminders and " . count($dueSoonInvoices) . " due soon reminders.");
    }

    protected function sendReminder(Invoice $invoice, string $type)
    {
        if (!$invoice->client->email) {
            return;
        }

        try {
            Mail::to($invoice->client->email)
                ->send(new InvoiceReminderMail($invoice, $type));

            $invoice->update(['last_reminder_at' => Carbon::now()]);

            // Mark as overdue if past due date
            if ($type === 'overdue') {
                $invoice->update(['status' => 'overdue']);
            }
        } catch (\Exception $e) {
            $this->error("Failed to send reminder for invoice {$invoice->number}: " . $e->getMessage());
        }
    }
}
