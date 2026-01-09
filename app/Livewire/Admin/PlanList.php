<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\SubscriptionPlan;

#[Layout('components.layouts.app')]
#[Title('Planų valdymas')]
class PlanList extends Component
{
    public $editingPlan = null;
    public $showModal = false;

    // Form fields
    public string $name = '';
    public string $price = '0';
    public ?int $invoice_limit = null;
    public bool $pdf_export = true;
    public bool $client_portal = false;
    public bool $custom_branding = false;
    public bool $api_access = false;
    public bool $email_reminders = true;

    public function editPlan($planId)
    {
        $this->editingPlan = SubscriptionPlan::find($planId);
        $this->name = $this->editingPlan->name;
        $this->price = $this->editingPlan->price;
        $this->invoice_limit = $this->editingPlan->invoice_limit;
        $this->pdf_export = $this->editingPlan->pdf_export;
        $this->client_portal = $this->editingPlan->client_portal;
        $this->custom_branding = $this->editingPlan->custom_branding;
        $this->api_access = $this->editingPlan->api_access;
        $this->email_reminders = $this->editingPlan->email_reminders;
        $this->showModal = true;
    }

    public function savePlan()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
        ]);

        $this->editingPlan->update([
            'name' => $this->name,
            'price' => $this->price,
            'invoice_limit' => $this->invoice_limit ?: null,
            'pdf_export' => $this->pdf_export,
            'client_portal' => $this->client_portal,
            'custom_branding' => $this->custom_branding,
            'api_access' => $this->api_access,
            'email_reminders' => $this->email_reminders,
        ]);

        $this->showModal = false;
        session()->flash('message', 'Planas atnaujintas sėkmingai.');
    }

    public function toggleStatus($planId)
    {
        $plan = SubscriptionPlan::find($planId);
        if ($plan->slug !== 'free') { // Don't allow disabling free plan
            $plan->update(['is_active' => !$plan->is_active]);
        }
    }

    public function render()
    {
        return view('livewire.admin.plan-list', [
            'plans' => SubscriptionPlan::orderBy('sort_order')->get(),
        ]);
    }
}
