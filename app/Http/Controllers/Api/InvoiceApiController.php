<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Invoice;
use App\Services\InvoiceNumberService;

class InvoiceApiController extends Controller
{
    public function index(Request $request)
    {
        $invoices = auth()->user()->invoices()
            ->with('client')
            ->when($request->status, fn($q) => $q->where('status', $request->status))
            ->latest()
            ->paginate($request->per_page ?? 15);

        return response()->json([
            'data' => $invoices->items(),
            'meta' => [
                'current_page' => $invoices->currentPage(),
                'last_page' => $invoices->lastPage(),
                'per_page' => $invoices->perPage(),
                'total' => $invoices->total(),
            ],
        ]);
    }

    public function show($id)
    {
        $invoice = auth()->user()->invoices()
            ->with(['client', 'lineItems'])
            ->findOrFail($id);

        return response()->json(['data' => $invoice]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'issue_date' => 'required|date',
            'due_date' => 'required|date',
            'tax_rate' => 'nullable|numeric|min:0|max:100',
            'notes' => 'nullable|string',
            'line_items' => 'required|array|min:1',
            'line_items.*.description' => 'required|string',
            'line_items.*.quantity' => 'required|numeric|min:0.01',
            'line_items.*.unit_price' => 'required|numeric|min:0',
        ]);

        $user = auth()->user();

        if (!$user->canCreateInvoice()) {
            return response()->json(['error' => 'Invoice limit reached'], 403);
        }

        $subtotal = collect($validated['line_items'])->sum(fn($i) => $i['quantity'] * $i['unit_price']);
        $taxRate = $validated['tax_rate'] ?? 21;
        $taxAmount = $subtotal * ($taxRate / 100);
        $total = $subtotal + $taxAmount;

        $invoice = Invoice::create([
            'user_id' => $user->id,
            'client_id' => $validated['client_id'],
            'number' => app(InvoiceNumberService::class)->generate($user),
            'status' => 'draft',
            'issue_date' => $validated['issue_date'],
            'due_date' => $validated['due_date'],
            'tax_rate' => $taxRate,
            'subtotal' => $subtotal,
            'tax_amount' => $taxAmount,
            'total' => $total,
            'notes' => $validated['notes'] ?? null,
        ]);

        foreach ($validated['line_items'] as $index => $item) {
            $invoice->lineItems()->create([
                'description' => $item['description'],
                'quantity' => $item['quantity'],
                'unit' => $item['unit'] ?? 'vnt.',
                'unit_price' => $item['unit_price'],
                'total' => $item['quantity'] * $item['unit_price'],
                'order' => $index,
            ]);
        }

        $user->incrementInvoiceCount();

        return response()->json([
            'data' => $invoice->load(['client', 'lineItems']),
            'message' => 'Invoice created',
        ], 201);
    }
}
