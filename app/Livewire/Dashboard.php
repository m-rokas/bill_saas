<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\Proposal;

#[Layout('components.layouts.app')]
#[Title('Pradžia')]
class Dashboard extends Component
{
    public function render()
    {
        $user = auth()->user();

        $stats = [
            'total_revenue' => $user->invoices()->where('status', 'paid')->sum('total'),
            'pending_revenue' => $user->invoices()->whereIn('status', ['sent', 'overdue'])->sum('total'),
            'total_clients' => $user->clients()->count(),
            'total_invoices' => $user->invoices()->count(),
            'total_proposals' => $user->proposals()->count(),
            'paid_invoices' => $user->invoices()->where('status', 'paid')->count(),
            'overdue_invoices' => $user->invoices()->where('status', 'overdue')->count(),
        ];

        $recentInvoices = $user->invoices()
            ->with('client')
            ->latest()
            ->take(5)
            ->get();

        $recentProposals = $user->proposals()
            ->with('client')
            ->latest()
            ->take(5)
            ->get();

        return view('livewire.dashboard', [
            'stats' => $stats,
            'recentInvoices' => $recentInvoices,
            'recentProposals' => $recentProposals,
        ]);
    }
}
