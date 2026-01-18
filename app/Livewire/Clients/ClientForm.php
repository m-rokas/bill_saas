<?php

namespace App\Livewire\Clients;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Client;

#[Layout('components.layouts.app')]
class ClientForm extends Component
{
    public ?Client $client = null;
    public bool $editing = false;

    public string $name = '';
    public string $email = '';
    public string $company_name = '';
    public string $company_code = '';
    public string $vat_code = '';
    public string $address = '';
    public string $phone = '';
    public string $notes = '';
    public string $bank_name = '';
    public string $bank_account = '';

    protected function rules()
    {
        return [
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'company_name' => 'nullable|string|max:255',
            'company_code' => 'nullable|string|max:50',
            'vat_code' => 'nullable|string|max:50',
            'address' => 'nullable|string|max:500',
            'phone' => 'nullable|string|max:50',
            'notes' => 'nullable|string|max:1000',
            'bank_name' => 'nullable|string|max:255',
            'bank_account' => 'nullable|string|max:100',
        ];
    }

    public function mount(?Client $client = null)
    {
        if ($client && $client->exists) {
            // Check ownership
            if ($client->user_id !== auth()->id()) {
                abort(403, 'Neturite prieigos prie šio kliento.');
            }

            $this->client = $client;
            $this->editing = true;
            $this->name = $client->name;
            $this->email = $client->email ?? '';
            $this->company_name = $client->company_name ?? '';
            $this->company_code = $client->company_code ?? '';
            $this->vat_code = $client->vat_code ?? '';
            $this->address = $client->address ?? '';
            $this->phone = $client->phone ?? '';
            $this->notes = $client->notes ?? '';
            $this->bank_name = $client->bank_name ?? '';
            $this->bank_account = $client->bank_account ?? '';
        }
    }

    public function save()
    {
        $this->validate();

        $data = [
            'name' => $this->name,
            'email' => $this->email ?: null,
            'company_name' => $this->company_name ?: null,
            'company_code' => $this->company_code ?: null,
            'vat_code' => $this->vat_code ?: null,
            'address' => $this->address ?: null,
            'phone' => $this->phone ?: null,
            'notes' => $this->notes ?: null,
            'bank_name' => $this->bank_name ?: null,
            'bank_account' => $this->bank_account ?: null,
        ];

        if ($this->editing) {
            $this->client->update($data);
            session()->flash('message', 'Klientas atnaujintas sėkmingai.');
        } else {
            auth()->user()->clients()->create($data);
            session()->flash('message', 'Klientas sukurtas sėkmingai.');
        }

        return redirect()->route('clients.index');
    }

    public function render()
    {
        return view('livewire.clients.client-form', [
            'title' => $this->editing ? 'Redaguoti klientą' : 'Naujas klientas',
        ]);
    }
}
