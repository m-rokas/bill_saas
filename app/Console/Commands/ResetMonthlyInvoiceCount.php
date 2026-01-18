<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\User;

class ResetMonthlyInvoiceCount extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'invoices:reset-monthly-count';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Reset invoice count for all free plan users at the beginning of each month';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $count = User::where('subscription_plan', 'free')
            ->where('invoice_count', '>', 0)
            ->update(['invoice_count' => 0]);

        $this->info("Reset invoice count for {$count} users.");

        return Command::SUCCESS;
    }
}
