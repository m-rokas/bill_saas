<?php

namespace App\Livewire\Invoices;

use Livewire\Component;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use App\Models\Invoice;
use App\Models\Client;
use App\Models\LineItem;
use App\Services\InvoiceNumberService;
use Carbon\Carbon;

#[Layout('components.layouts.app')]
class InvoiceForm extends Component
{
    public ?Invoice $invoice = null;
    public bool $editing = false;

    public ?int $client_id = null;
    public string $issue_date = '';
    public string $due_date = '';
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
            'issue_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:issue_date',
            'tax_rate' => 'required|numeric|min:0|max:100',
            'notes' => 'nullable|string|max:1000',
            'pdf_template' => 'required|string|in:modern,corporate,minimal',
            'lineItems' => 'required|array|min:1',
            'lineItems.*.description' => 'required|string|max:255',
            'lineItems.*.quantity' => 'required|numeric|min:0.01',
            'lineItems.*.unit_price' => 'required|numeric|min:0',
        ];
    }

    public function mount(?Invoice $invoice = null)
    {
        if ($invoice && $invoice->exists) {
            // Check ownership
            if ($invoice->user_id !== auth()->id()) {
                abort(403, 'Neturite prieigos prie šios sąskaitos.');
            }

            $this->invoice = $invoice;
            $this->editing = true;
            $this->client_id = $invoice->client_id;
            // Use Carbon::parse to satisfy IDE type checks
            $this->issue_date = $invoice->issue_date ? Carbon::parse($invoice->issue_date)->format('Y-m-d') : now()->format('Y-m-d');
            $this->due_date = $invoice->due_date ? Carbon::parse($invoice->due_date)->format('Y-m-d') : now()->addDays(14)->format('Y-m-d');
            $this->tax_rate = (float) $invoice->tax_rate;
            $this->notes = $invoice->notes ?? '';
            $this->status = $invoice->status;
            $this->pdf_template = $invoice->pdf_template ?? 'modern';


            $this->lineItems = $invoice->lineItems->map(function ($item) {
                return [
                    'id' => $item->id,
                    'description' => $item->description,
                    'quantity' => (float) $item->quantity,
                    'unit' => $item->unit,
                    'unit_price' => (float) $item->unit_price,
                ];
            })->toArray();
        } else {
            $this->issue_date = now()->format('Y-m-d');
            $this->due_date = now()->addDays(14)->format('Y-m-d');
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

        // Check subscription limit
        if (!$this->editing && !$user->canCreateInvoice()) {
            session()->flash('error', 'Pasiekėte sąskaitų limitą. Atnaujinkite planą.');
            return;
        }

        $number = $this->editing
            ? $this->invoice->number
            : app(InvoiceNumberService::class)->generate($user);

        $data = [
            'client_id' => $this->client_id,
            'number' => $number,
            'issue_date' => $this->issue_date,
            'due_date' => $this->due_date,
            'tax_rate' => $this->tax_rate,
            'notes' => $this->notes ?: null,
            'status' => $this->status,
            'subtotal' => $this->subtotal,
            'tax_amount' => $this->taxAmount,
            'total' => $this->total,
            'pdf_template' => $this->pdf_template,

        ];

        if ($this->editing) {
            $this->invoice->update($data);
            $invoice = $this->invoice;

            // Delete removed items
            $existingIds = collect($this->lineItems)->pluck('id')->filter();
            $invoice->lineItems()->whereNotIn('id', $existingIds)->delete();
        } else {
            $data['user_id'] = $user->id;
            $invoice = Invoice::create($data);
            $user->incrementInvoiceCount();
        }

        // Save line items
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
                $invoice->lineItems()->create([
                    'description' => $item['description'],
                    'quantity' => $item['quantity'],
                    'unit' => $item['unit'] ?? 'vnt.',
                    'unit_price' => $item['unit_price'],
                    'total' => $item['quantity'] * $item['unit_price'],
                    'order' => $index,
                ]);
            }
        }

        session()->flash('message', $this->editing ? 'Sąskaita atnaujinta sėkmingai.' : 'Sąskaita sukurta sėkmingai.');
        return redirect()->route('invoices.show', $invoice);
    }

    public function render()
    {
        $clients = auth()->user()->clients()->orderBy('name')->get();

        return view('livewire.invoices.invoice-form', [
            'clients' => $clients,
            'title' => $this->editing ? 'Redaguoti sąskaitą' : 'Nauja sąskaita',
        ]);
    }
}
