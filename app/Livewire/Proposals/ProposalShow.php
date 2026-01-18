<?php

namespace App\Livewire\Proposals;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Proposal;
use App\Models\Invoice;
use App\Services\InvoiceNumberService;

#[Layout('components.layouts.app')]
class ProposalShow extends Component
{
    public Proposal $proposal;

    public function mount(Proposal $proposal)
    {
        // Check ownership
        if ($proposal->user_id !== auth()->id()) {
            abort(403, 'Neturite prieigos prie šio pasiūlymo.');
        }

        $this->proposal = $proposal->load(['client', 'lineItems']);
    }

    public function markAsAccepted()
    {
        $this->proposal->update(['status' => 'accepted']);
        session()->flash('message', 'Pasiūlymas priimtas.');
    }

    public function markAsRejected()
    {
        $this->proposal->update(['status' => 'rejected']);
        session()->flash('message', 'Pasiūlymas atmestas.');
    }

    public function convertToInvoice()
    {
        $user = auth()->user();

        if (!$user->canCreateInvoice()) {
            session()->flash('error', 'Pasiekėte sąskaitų limitą. Atnaujinkite planą.');
            return;
        }

        $invoice = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $this->proposal->client_id,
            'proposal_id' => $this->proposal->id,
            'number' => app(InvoiceNumberService::class)->generate($user),
            'status' => 'draft',
            'issue_date' => now(),
            'due_date' => now()->addDays(14),
            'tax_rate' => $this->proposal->tax_rate,
            'subtotal' => $this->proposal->subtotal,
            'tax_amount' => $this->proposal->tax_amount,
            'total' => $this->proposal->total,
            'notes' => $this->proposal->notes,
        ]);

        foreach ($this->proposal->lineItems as $item) {
            $invoice->lineItems()->create([
                'description' => $item->description,
                'quantity' => $item->quantity,
                'unit' => $item->unit,
                'unit_price' => $item->unit_price,
                'total' => $item->total,
                'order' => $item->order,
            ]);
        }

        $user->incrementInvoiceCount();

        session()->flash('message', 'Sąskaita sukurta iš pasiūlymo.');
        return redirect()->route('invoices.show', $invoice);
    }

    public function render()
    {
        return view('livewire.proposals.proposal-show', [
            'title' => 'Pasiūlymas ' . $this->proposal->number,
        ]);
    }
}
