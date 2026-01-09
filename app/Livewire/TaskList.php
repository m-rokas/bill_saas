<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use App\Models\Task;

#[Layout('components.layouts.app')]
class TaskList extends Component
{
    public string $filter = 'pending'; // pending, completed, all
    public string $priority = '';
    public bool $showModal = false;

    // Form
    public string $title = '';
    public string $description = '';
    public string $priority_form = 'medium';
    public ?string $due_date = null;
    public ?int $client_id = null;

    public function createTask()
    {
        $this->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority_form' => 'in:low,medium,high',
            'due_date' => 'nullable|date',
        ]);

        auth()->user()->tasks()->create([
            'title' => $this->title,
            'description' => $this->description,
            'priority' => $this->priority_form,
            'due_date' => $this->due_date,
            'client_id' => $this->client_id,
        ]);

        $this->reset(['title', 'description', 'priority_form', 'due_date', 'client_id']);
        $this->showModal = false;
        session()->flash('message', 'Užduotis sukurta.');
    }

    public function toggleComplete($taskId)
    {
        $task = auth()->user()->tasks()->findOrFail($taskId);

        if ($task->is_completed) {
            $task->update(['is_completed' => false, 'completed_at' => null]);
        } else {
            $task->markComplete();
        }
    }

    public function deleteTask($taskId)
    {
        auth()->user()->tasks()->findOrFail($taskId)->delete();
        session()->flash('message', 'Užduotis ištrinta.');
    }

    public function render()
    {
        $query = auth()->user()->tasks()->with('client')->latest();

        if ($this->filter === 'pending') {
            $query->where('is_completed', false);
        } elseif ($this->filter === 'completed') {
            $query->where('is_completed', true);
        }

        if ($this->priority) {
            $query->where('priority', $this->priority);
        }

        return view('livewire.task-list', [
            'tasks' => $query->get(),
            'clients' => auth()->user()->clients()->get(['id', 'name']),
            'stats' => [
                'total' => auth()->user()->tasks()->count(),
                'pending' => auth()->user()->tasks()->where('is_completed', false)->count(),
                'overdue' => auth()->user()->tasks()->where('is_completed', false)->whereDate('due_date', '<', now())->count(),
            ],
        ]);
    }
}
