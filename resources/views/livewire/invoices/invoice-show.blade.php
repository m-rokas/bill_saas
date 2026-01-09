<div>
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('invoices.index') }}"
                    class="inline-flex items-center text-slate-400 hover:text-white mb-4 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Grįžti į sąrašą
                </a>
                <h1 class="text-2xl font-bold text-white">Sąskaita {{ $invoice->number }}</h1>
            </div>
            <div class="flex items-center space-x-3">
                @if($invoice->status === 'draft')
                    <button wire:click="markAsSent"
                        class="px-4 py-2 bg-blue-500/20 text-blue-400 border border-blue-500/30 hover:bg-blue-500/30 rounded-xl transition-colors">
                        Pažymėti kaip išsiųstą
                    </button>
                @elseif($invoice->status === 'sent' || $invoice->status === 'overdue')
                    <button wire:click="markAsPaid"
                        class="px-4 py-2 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 rounded-xl transition-colors">
                        Pažymėti kaip apmokėtą
                    </button>
                @endif

                @if($invoice->client->email)
                    <form action="{{ route('invoices.send', $invoice) }}" method="POST" class="inline">
                        @csrf
                        <button type="submit"
                            class="px-4 py-2 bg-violet-500/20 text-violet-400 border border-violet-500/30 hover:bg-violet-500/30 rounded-xl transition-colors flex items-center">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                            Siųsti el. paštu
                        </button>
                    </form>
                @endif

                <!-- Template Selector -->
                <div class="relative">
                    <select wire:model.live="selectedTemplate" wire:change="changeTemplate($event.target.value)"
                        class="bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-2 text-white text-sm appearance-none pr-10 focus:border-violet-500 focus:ring-0">
                        @foreach($templates as $key => $name)
                            <option value="{{ $key }}">{{ $name }}</option>
                        @endforeach
                    </select>
                    <svg class="w-4 h-4 text-slate-400 absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"
                        fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M8 9l4-4 4 4m0 6l-4 4-4-4" />
                    </svg>
                </div>

                <button wire:click="downloadPdf"
                    class="px-4 py-2 bg-slate-700/50 text-white hover:bg-slate-700 rounded-xl transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    Atsisiųsti PDF
                </button>
                <a href="{{ route('invoices.edit', $invoice) }}" class="btn-gradient px-4 py-2 rounded-xl text-white">
                    Redaguoti
                </a>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
                {{ session('message') }}
            </div>
        @endif

        <!-- Invoice Preview -->
        <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">
            <div class="p-8">
                <!-- Header -->
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">SĄSKAITA FAKTŪRA</h2>
                        <p class="text-gray-500">Nr. {{ $invoice->number }}</p>
                    </div>
                    <div class="text-right">
                        <span
                            class="inline-block px-4 py-2 text-sm font-semibold rounded-full status-{{ $invoice->status }}">
                            {{ $invoice->status_label }}
                        </span>
                    </div>
                </div>

                <!-- Client & Dates -->
                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Gavėjas</h3>
                        <p class="text-lg font-medium text-gray-900">{{ $invoice->client->display_name }}</p>
                        @if($invoice->client->company_code)
                            <p class="text-gray-600">Įm. kodas: {{ $invoice->client->company_code }}</p>
                        @endif
                        @if($invoice->client->vat_code)
                            <p class="text-gray-600">PVM kodas: {{ $invoice->client->vat_code }}</p>
                        @endif
                        @if($invoice->client->address)
                            <p class="text-gray-600">{{ $invoice->client->address }}</p>
                        @endif
                    </div>
                    <div class="text-right">
                        <div class="mb-4">
                            <p class="text-sm text-gray-400">Išrašymo data</p>
                            <p class="text-gray-900 font-medium">{{ $invoice->issue_date->format('Y-m-d') }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-gray-400">Apmokėti iki</p>
                            <p class="text-gray-900 font-medium">{{ $invoice->due_date->format('Y-m-d') }}</p>
                        </div>
                    </div>
                </div>

                <!-- Line Items -->
                <table class="w-full mb-8">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="py-3 text-left text-sm font-semibold text-gray-400 uppercase tracking-wider">
                                Aprašymas</th>
                            <th class="py-3 text-right text-sm font-semibold text-gray-400 uppercase tracking-wider">
                                Kiekis</th>
                            <th class="py-3 text-right text-sm font-semibold text-gray-400 uppercase tracking-wider">
                                Kaina</th>
                            <th class="py-3 text-right text-sm font-semibold text-gray-400 uppercase tracking-wider">
                                Suma</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($invoice->lineItems as $item)
                            <tr>
                                <td class="py-4 text-gray-900">{{ $item->description }}</td>
                                <td class="py-4 text-right text-gray-600">{{ $item->quantity }} {{ $item->unit }}</td>
                                <td class="py-4 text-right text-gray-600">€{{ number_format($item->unit_price, 2) }}</td>
                                <td class="py-4 text-right text-gray-900 font-medium">€{{ number_format($item->total, 2) }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <!-- Totals -->
                <div class="flex justify-end">
                    <div class="w-72">
                        <div class="flex justify-between py-2">
                            <span class="text-gray-500">Suma be PVM:</span>
                            <span class="text-gray-900">€{{ number_format($invoice->subtotal, 2) }}</span>
                        </div>
                        <div class="flex justify-between py-2">
                            <span class="text-gray-500">PVM ({{ $invoice->tax_rate }}%):</span>
                            <span class="text-gray-900">€{{ number_format($invoice->tax_amount, 2) }}</span>
                        </div>
                        <div class="flex justify-between py-3 border-t-2 border-gray-200 font-bold text-lg">
                            <span class="text-gray-900">Viso:</span>
                            <span class="text-violet-600">€{{ number_format($invoice->total, 2) }}</span>
                        </div>
                    </div>
                </div>

                @if($invoice->notes)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Pastabos</h3>
                        <p class="text-gray-600">{{ $invoice->notes }}</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Client Portal Link -->
        @if(auth()->user()->canAccessClientPortal())
            <div
                class="mt-6 bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6">
                <h3 class="text-lg font-semibold text-white mb-2">Kliento portalas</h3>
                <p class="text-slate-400 mb-4">Pasidalinkite šia nuoroda su klientu:</p>
                <div class="flex items-center space-x-4">
                    <input type="text" readonly value="{{ $invoice->public_url }}"
                        class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-slate-300">
                    <button onclick="navigator.clipboard.writeText('{{ $invoice->public_url }}')"
                        class="px-4 py-3 bg-violet-500/20 text-violet-400 border border-violet-500/30 hover:bg-violet-500/30 rounded-xl transition-colors">
                        Kopijuoti
                    </button>
                </div>
            </div>
        @endif
    </div>
</div>