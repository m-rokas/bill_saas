<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\Client;

#[Layout('components.layouts.app')]
#[Title('Klientai')]
class ClientList extends Component
{
    use WithPagination;

    public string $search = '';
    public bool $showDeleteModal = false;
    public ?int $deleteId = null;

    public function updatingSearch()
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
            $client = auth()->user()->clients()->findOrFail($this->deleteId);
            $client->delete();
            session()->flash('message', 'Klientas ištrintas sėkmingai.');
        }
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $clients = auth()->user()->clients()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('company_name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->withCount(['invoices', 'proposals'])
            ->latest()
            ->paginate(10);

        return view('livewire.clients.client-list', [
            'clients' => $clients,
        ]);
    }
}
