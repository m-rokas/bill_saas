<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\User;

#[Layout('components.layouts.app')]
class UserEdit extends Component
{
    public User $user;

    public string $name = '';
    public string $email = '';
    public string $subscription_plan = 'free';
    public int $invoice_count = 0;
    public bool $is_admin = false;

    public function mount(User $user)
    {
        $this->user = $user;
        $this->name = $user->name;
        $this->email = $user->email;
        $this->subscription_plan = $user->subscription_plan;
        $this->invoice_count = $user->invoice_count;
        $this->is_admin = $user->is_admin ?? false;
    }

    public function save()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,' . $this->user->id,
            'subscription_plan' => 'required|in:free,pro,business',
            'invoice_count' => 'required|integer|min:0',
        ]);

        $this->user->update([
            'name' => $this->name,
            'email' => $this->email,
            'subscription_plan' => $this->subscription_plan,
            'invoice_count' => $this->invoice_count,
            'is_admin' => $this->is_admin,
        ]);

        session()->flash('message', 'Vartotojas atnaujintas sėkmingai.');
        return redirect()->route('admin.users.index');
    }

    public function render()
    {
        return view('livewire.admin.user-edit', [
            'title' => 'Redaguoti vartotoją: ' . $this->user->name,
        ]);
    }
}
