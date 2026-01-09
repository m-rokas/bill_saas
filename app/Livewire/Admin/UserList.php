<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithPagination;
use App\Models\User;

#[Layout('components.layouts.app')]
#[Title('Vartotojų valdymas')]
class UserList extends Component
{
    use WithPagination;

    public string $search = '';
    public string $plan = '';

    public function updatingSearch()
    {
        $this->resetPage();
    }

    public function changePlan($userId, $plan)
    {
        $user = User::findOrFail($userId);
        $user->update([
            'subscription_plan' => $plan,
            'invoice_count' => $plan === 'free' ? $user->invoice_count : 0,
        ]);
        session()->flash('message', 'Planas pakeistas sėkmingai.');
    }

    public function toggleAdmin($userId)
    {
        $user = User::findOrFail($userId);
        $user->update(['is_admin' => !$user->is_admin]);
        session()->flash('message', $user->is_admin ? 'Vartotojas tapo administratoriumi.' : 'Administratoriaus teisės pašalintos.');
    }

    public function render()
    {
        $users = User::query()
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                        ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->plan, function ($query) {
                $query->where('subscription_plan', $this->plan);
            })
            ->withCount('invoices', 'clients', 'proposals')
            ->latest()
            ->paginate(15);

        $stats = [
            'total_users' => User::count(),
            'free_users' => User::where('subscription_plan', 'free')->count(),
            'pro_users' => User::where('subscription_plan', 'pro')->count(),
            'business_users' => User::where('subscription_plan', 'business')->count(),
        ];

        return view('livewire.admin.user-list', [
            'users' => $users,
            'stats' => $stats,
        ]);
    }
}
