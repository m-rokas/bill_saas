<div x-data="{ }">
    <div class="max-w-4xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('invoices.index') }}"
                class="inline-flex items-center text-slate-400 hover:text-white mb-4 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Grįžti į sąrašą
            </a>
            <h1 class="text-2xl font-bold text-white">{{ $editing ? 'Redaguoti sąskaitą' : 'Nauja sąskaita' }}</h1>
        </div>

        @if(session()->has('error'))
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-400">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form -->
        <form wire:submit="save" class="space-y-6">
            <!-- Client & Dates -->
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white">Pagrindiniai duomenys</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Client -->
                    <div class="md:col-span-3">
                        <label class="block text-sm font-medium text-slate-300 mb-2">Klientas *</label>
                        <select wire:model="client_id"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                            <option value="">Pasirinkite klientą</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->display_name }}</option>
                            @endforeach
                        </select>
                        @error('client_id') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Issue Date -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Išrašymo data *</label>
                        <input type="date" wire:model="issue_date"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                        @error('issue_date') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Due Date -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Apmokėjimo terminas *</label>
                        <input type="date" wire:model="due_date"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                        @error('due_date') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Tax Rate -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">PVM tarifas (%)</label>
                        <input type="number" wire:model.live="tax_rate" step="0.01"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                        @error('tax_rate') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- PDF Template -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Šablonas</label>
                        <select wire:model="pdf_template"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                            <option value="modern">Modernus (Default)</option>
                            <option value="corporate">Korporatyvinis</option>
                            <option value="minimal">Minimalistinis</option>
                        </select>
                        @error('pdf_template') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <!-- Line Items -->
            <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-lg font-semibold text-white">Eilutės</h2>
                    <button type="button" wire:click="addLineItem"
                        class="text-violet-400 hover:text-violet-300 text-sm flex items-center">
                        <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                        </svg>
                        Pridėti eilutę
                    </button>
                </div>

                <div class="space-y-4">
                    @foreach($lineItems as $index => $item)
                        <div class="bg-slate-800/50 rounded-xl p-4 border border-slate-700/30" wire:key="item-{{ $index }}">
                            <div class="grid grid-cols-12 gap-4">
                                <!-- Description -->
                                <div class="col-span-12 md:col-span-5">
                                    <label class="block text-xs font-medium text-slate-400 mb-1">Aprašymas</label>
                                    <input type="text" wire:model="lineItems.{{ $index }}.description"
                                        class="w-full bg-slate-700/50 border border-slate-600/50 rounded-lg px-3 py-2 text-white text-sm focus:border-violet-500 focus:ring-0"
                                        placeholder="Paslauga ar prekė">
                                </div>

                                <!-- Quantity -->
                                <div class="col-span-4 md:col-span-2">
                                    <label class="block text-xs font-medium text-slate-400 mb-1">Kiekis</label>
                                    <input type="number" wire:model.live="lineItems.{{ $index }}.quantity" step="0.01"
                                        min="0.01"
                                        class="w-full bg-slate-700/50 border border-slate-600/50 rounded-lg px-3 py-2 text-white text-sm focus:border-violet-500 focus:ring-0">
                                </div>

                                <!-- Unit Price -->
                                <div class="col-span-4 md:col-span-2">
                                    <label class="block text-xs font-medium text-slate-400 mb-1">Kaina (€)</label>
                                    <input type="number" wire:model.live="lineItems.{{ $index }}.unit_price" step="0.01"
                                        min="0"
                                        class="w-full bg-slate-700/50 border border-slate-600/50 rounded-lg px-3 py-2 text-white text-sm focus:border-violet-500 focus:ring-0">
                                </div>

                                <!-- Total -->
                                <div class="col-span-3 md:col-span-2">
                                    <label class="block text-xs font-medium text-slate-400 mb-1">Suma</label>
                                    <div class="px-3 py-2 bg-slate-700/30 rounded-lg text-white text-sm font-medium">
                                        €{{ number_format(($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0), 2) }}
                                    </div>
                                </div>

                                <!-- Remove -->
                                <div class="col-span-1 flex items-end justify-center">
                                    @if(count($lineItems) > 1)
                                        <button type="button" wire:click="removeLineItem({{ $index }})"
                                            class="p-2 text-red-400 hover:bg-red-500/10 rounded-lg transition-colors">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
                @error('lineItems') <span class="text-red-400 text-sm mt-2 block">{{ $message }}</span> @enderror

                <!-- Totals -->
                <div class="mt-6 pt-6 border-t border-slate-700/50">
                    <div class="flex justify-end">
                        <div class="w-64 space-y-2">
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400">Suma be PVM:</span>
                                <span class="text-white font-medium">€{{ number_format($this->subtotal, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-sm">
                                <span class="text-slate-400">PVM ({{ $tax_rate }}%):</span>
                                <span class="text-white font-medium">€{{ number_format($this->taxAmount, 2) }}</span>
                            </div>
                            <div class="flex justify-between text-lg font-semibold pt-2 border-t border-slate-700/50">
                                <span class="text-white">Viso:</span>
                                <span class="text-violet-400">€{{ number_format($this->total, 2) }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Notes -->
            <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Pastabos</h2>
                <textarea wire:model="notes" rows="3"
                    class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                    placeholder="Papildomos pastabos sąskaitoje..."></textarea>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('invoices.index') }}"
                    class="px-6 py-3 text-slate-300 hover:text-white transition-colors">
                    Atšaukti
                </a>
                <button type="submit" class="btn-gradient px-6 py-3 rounded-xl text-white font-medium">
                    {{ $editing ? 'Išsaugoti' : 'Sukurti sąskaitą' }}
                </button>
            </div>
        </form>
    </div>
</div>