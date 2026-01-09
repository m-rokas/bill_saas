<?php

namespace App\Services;

use App\Models\User;

class InvoiceNumberService
{
    public function generate(User $user): string
    {
        $year = now()->format('Y');
        $count = $user->invoices()->whereYear('created_at', $year)->count() + 1;

        return sprintf('INV-%s-%04d', $year, $count);
    }
}
