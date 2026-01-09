<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\WithFileUploads;
use App\Models\BrandingSetting;

#[Layout('components.layouts.app')]
#[Title('Nustatymai')]
class Settings extends Component
{
    use WithFileUploads;

    public string $company_name = '';
    public string $company_address = '';
    public string $company_code = '';
    public string $vat_code = '';
    public string $bank_name = '';
    public string $bank_account = '';
    public string $phone = '';
    public string $email = '';
    public string $website = '';
    public string $primary_color = '#8B5CF6';
    public string $accent_color = '#D946EF';
    public $logo = null;
    public ?string $current_logo = null;

    public function mount()
    {
        $branding = auth()->user()->brandingSetting;

        if ($branding) {
            $this->company_name = $branding->company_name ?? '';
            $this->company_address = $branding->company_address ?? '';
            $this->company_code = $branding->company_code ?? '';
            $this->vat_code = $branding->vat_code ?? '';
            $this->bank_name = $branding->bank_name ?? '';
            $this->bank_account = $branding->bank_account ?? '';
            $this->phone = $branding->phone ?? '';
            $this->email = $branding->email ?? '';
            $this->website = $branding->website ?? '';
            $this->primary_color = $branding->primary_color ?? '#8B5CF6';
            $this->accent_color = $branding->accent_color ?? '#D946EF';
            $this->current_logo = $branding->logo_url;
        }
    }

    public function save()
    {
        $user = auth()->user();

        $data = [
            'company_name' => $this->company_name ?: null,
            'company_address' => $this->company_address ?: null,
            'company_code' => $this->company_code ?: null,
            'vat_code' => $this->vat_code ?: null,
            'bank_name' => $this->bank_name ?: null,
            'bank_account' => $this->bank_account ?: null,
            'phone' => $this->phone ?: null,
            'email' => $this->email ?: null,
            'website' => $this->website ?: null,
        ];

        if ($user->canCustomizeBranding()) {
            $data['primary_color'] = $this->primary_color;
            $data['accent_color'] = $this->accent_color;

            if ($this->logo) {
                $path = $this->logo->store('logos', 'public');
                $data['logo_path'] = $path;
            }
        }

        $user->brandingSetting()->updateOrCreate(
            ['user_id' => $user->id],
            $data
        );

        session()->flash('message', 'Nustatymai išsaugoti sėkmingai.');
    }

    public function render()
    {
        return view('livewire.settings');
    }
}
