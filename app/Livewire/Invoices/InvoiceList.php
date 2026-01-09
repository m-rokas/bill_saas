<?php

namespace App\Livewire\Invoices;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\Invoice;

#[Layout('components.layouts.app')]
#[Title('Sąskaitos')]
class InvoiceList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $status = '';
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function updatingStatus()
    {
        $this->resetPage();
    }

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            $invoice = auth()->user()->invoices()->findOrFail($this->deleteId);
            $invoice->delete();
            session()->flash('message', 'Sąskaita ištrinta sėkmingai.');
        }
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function markAsPaid($id)
    {
        $invoice = auth()->user()->invoices()->findOrFail($id);
        $invoice->markAsPaid();
        session()->flash('message', 'Sąskaita pažymėta kaip apmokėta.');
    }

    public function render()
    {
        $invoices = auth()->user()->invoices()
            ->with('client')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('number', 'like', '%' . $this->search . '%')
                        ->orWhereHas('client', function ($cq) {
                            $cq->where('name', 'like', '%' . $this->search . '%')
                                ->orWhere('company_name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.invoices.invoice-list', [
            'invoices' => $invoices,
        ]);
    }
}
