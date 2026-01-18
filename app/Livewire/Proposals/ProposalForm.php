<?php

namespace App\Livewire\Proposals;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Proposal;
use App\Models\Invoice;
use App\Models\LineItem;
use App\Services\ProposalNumberService;
use App\Services\InvoiceNumberService;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class ProposalForm extends Component
{
    public ?Proposal $proposal = null;
    public bool $editing = false;

    public ?int $client_id = null;
    public string $title = '';
    public ?string $valid_until = null;
    public float $tax_rate = 21;
    public string $notes = '';
    public string $status = 'draft';
    public string $pdf_template = 'modern';

    public array $lineItems = [];

    protected function rules()
    {
        return [
            'client_id' => ['required', 'exists:clients,id', function ($attribute, $value, $fail) {
                if (!auth()->user()->clients()->where('id', $value)->exists()) {
                    $fail('Pasirinktas klientas jums nepriklauso.');
                }
            }],
            'title' => 'required|string|max:255',
            'valid_until' => 'nullable|date',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000',
            'pdf_template' => 'required|string|in:modern,corporate,minimal',
            'lineItems' => 'required|array|min:1',
            'lineItems.*.description' => 'required|string|max:255',
            'lineItems.*.quantity' => 'required|numeric|min:0.01',
            'lineItems.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function mount(?Proposal $proposal = null)
    {
        if ($proposal && $proposal->exists) {
            // Check ownership
            if ($proposal->user_id !== auth()->id()) {
                abort(403, 'Neturite prieigos prie šio pasiūlymo.');
            }

            $this->proposal = $proposal;
            $this->editing = true;
            $this->client_id = $proposal->client_id;
            $this->title = $proposal->title;
            // Handle optional valid_until
            $this->valid_until = $proposal->valid_until ? Carbon::parse($proposal->valid_until)->format('Y-m-d') : null;
            $this->tax_rate = (float) $proposal->tax_rate;
            $this->notes = $proposal->notes ?? '';
            $this->status = $proposal->status;
            $this->pdf_template = $proposal->pdf_template ?? 'modern';


            $this->lineItems = $proposal->lineItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'description' => $item->description,
                    'quantity' => (float) $item->quantity,
                    'unit' => $item->unit,
                    'unit_price' => (float) $item->unit_price,
                ];
            })->toArray();
        } else {
            $this->valid_until = now()->addDays(30)->format('Y-m-d');
            $this->addLineItem();
        }
    }

    public function addLineItem()
    {
        $this->lineItems[] = [
            'id' => null,
            'description' => '',
            'quantity' => 1,
            'unit' => 'vnt.',
            'unit_price' => 0,
        ];
    }

    public function removeLineItem($index)
    {
        unset($this->lineItems[$index]);
        $this->lineItems = array_values($this->lineItems);
    }

    public function getSubtotalProperty()
    {
        return collect($this->lineItems)->sum(function ($item) {
            return ($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0);
        });
    }

    public function getTaxAmountProperty()
    {
        return $this->subtotal * ($this->tax_rate / 100);
    }

    public function getTotalProperty()
    {
        return $this->subtotal + $this->taxAmount;
    }

    public function save()
    {
        $this->validate();

        $user = auth()->user();
        $number = $this->editing
            ? $this->proposal->number
            : app(ProposalNumberService::class)->generate($user);

        $data = [
            'client_id' => $this->client_id,
            'number' => $number,
            'title' => $this->title,
            'valid_until' => $this->valid_until ?: null,
            'tax_rate' => $this->tax_rate,
            'notes' => $this->notes ?: null,
            'status' => $this->status,
            'pdf_template' => $this->pdf_template,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->taxAmount,
            'total' => $this->total,
        ];

        if ($this->editing) {
            $this->proposal->update($data);
            $proposal = $this->proposal;

            $existingIds = collect($this->lineItems)->pluck('id')->filter();
            $proposal->lineItems()->whereNotIn('id', $existingIds)->delete();
        } else {
            $data['user_id'] = $user->id;
            $proposal = Proposal::create($data);
        }

        foreach ($this->lineItems as $index => $item) {
            if (!empty($item['id'])) {
                LineItem::find($item['id'])->update([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'] ?? 'vnt.',
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                    'order' => $index,
                ]);
            } else {
                $proposal->lineItems()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'] ?? 'vnt.',
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                    'order' => $index,
                ]);
            }
        }

        session()->flash('message', $this->editing ? 'Pasiūlymas atnaujintas.' : 'Pasiūlymas sukurtas.');
        return redirect()->route('proposals.show', $proposal);
    }

    public function render()
    {
        $clients = auth()->user()->clients()->orderBy('name')->get();

        return view('livewire.proposals.proposal-form', [
            'clients' => $clients,
            'title' => $this->editing ? 'Redaguoti pasiūlymą' : 'Naujas pasiūlymas',
        ]);
    }
}
