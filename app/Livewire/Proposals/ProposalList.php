<?php

namespace App\Livewire\Proposals;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\Proposal;

#[Layout('components.layouts.app')]
#[Title('Pasiūlymai')]
class ProposalList extends Component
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

    public function confirmDelete($id)
    {
        $this->deleteId = $id;
        $this->showDeleteModal = true;
    }

    public function delete()
    {
        if ($this->deleteId) {
            $proposal = auth()->user()->proposals()->findOrFail($this->deleteId);
            $proposal->delete();
            session()->flash('message', 'Pasiūlymas ištrintas sėkmingai.');
        }
        $this->showDeleteModal = false;
        $this->deleteId = null;
    }

    public function render()
    {
        $proposals = auth()->user()->proposals()
            ->with('client')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('title', 'like', '%' . $this->search . '%')
                        ->orWhere('number', 'like', '%' . $this->search . '%')
                        ->orWhereHas('client', function ($cq) {
                            $cq->where('name', 'like', '%' . $this->search . '%');
                        });
                });
            })
            ->when($this->status, function ($query) {
                $query->where('status', $this->status);
            })
            ->latest()
            ->paginate(10);

        return view('livewire.proposals.proposal-list', [
            'proposals' => $proposals,
        ]);
    }
}
