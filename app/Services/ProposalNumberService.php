<?php

namespace App\Services;

use App\Models\User;

class ProposalNumberService
{
    public function generate(User $user): string
    {
        $year = now()->format('Y');
        $count = $user->proposals()->whereYear('created_at', $year)->count() + 1;

        return sprintf('PAS-%s-%04d', $year, $count);
    }
}
