<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Prenumeratos Planai</h1>
            <p class="text-slate-400 mt-1">Valdykite planų kainas ir funkcijas</p>
        </div>
    </div>

    @if(session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
            {{ session('message') }}
        </div>
    @endif

    <!-- Plans Grid -->
    <div class="grid grid-cols-3 gap-6">
        @foreach($plans as $plan)
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 {{ !$plan->is_active ? 'opacity-50' : '' }}">
                <!-- Plan Header -->
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <span
                            class="px-3 py-1 text-xs font-semibold rounded-full 
                            {{ $plan->slug === 'business' ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white' :
            ($plan->slug === 'pro' ? 'bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white' : 'bg-slate-700 text-slate-300') }}">
                            {{ strtoupper($plan->slug) }}
                        </span>
                    </div>
                    <button wire:click="toggleStatus({{ $plan->id }})"
                        class="text-slate-400 hover:text-white transition-colors" {{ $plan->slug === 'free' ? 'disabled' : '' }}>
                        @if($plan->is_active)
                            <svg class="w-5 h-5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" />
                            </svg>
                        @else
                            <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" />
                            </svg>
                        @endif
                    </button>
                </div>

                <h3 class="text-xl font-bold text-white mb-1">{{ $plan->name }}</h3>
                <div class="mb-4">
                    <span class="text-3xl font-bold text-white">€{{ number_format($plan->price, 0) }}</span>
                    <span class="text-slate-400">/mėn</span>
                </div>

                <!-- Features -->
                <div class="space-y-2 mb-6">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-400">Sąskaitos/mėn</span>
                        <span class="text-white font-medium">{{ $plan->invoice_limit_label }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-400">PDF eksportas</span>
                        <span
                            class="{{ $plan->pdf_export ? 'text-emerald-400' : 'text-slate-500' }}">{{ $plan->pdf_export ? '✓' : '✗' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-400">Kliento portalas</span>
                        <span
                            class="{{ $plan->client_portal ? 'text-emerald-400' : 'text-slate-500' }}">{{ $plan->client_portal ? '✓' : '✗' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-400">Custom branding</span>
                        <span
                            class="{{ $plan->custom_branding ? 'text-emerald-400' : 'text-slate-500' }}">{{ $plan->custom_branding ? '✓' : '✗' }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-slate-400">API prieiga</span>
                        <span
                            class="{{ $plan->api_access ? 'text-emerald-400' : 'text-slate-500' }}">{{ $plan->api_access ? '✓' : '✗' }}</span>
                    </div>
                </div>

                <button wire:click="editPlan({{ $plan->id }})"
                    class="w-full py-2 bg-slate-700/50 hover:bg-slate-700 text-white rounded-xl transition-colors">
                    Redaguoti
                </button>
            </div>
        @endforeach
    </div>

    <!-- Edit Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
            wire:click.self="$set('showModal', false)">
            <div class="bg-slate-800 rounded-2xl p-6 w-full max-w-md border border-slate-700">
                <h2 class="text-xl font-bold text-white mb-6">Redaguoti planą: {{ $editingPlan->name }}</h2>

                <form wire:submit="savePlan" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Pavadinimas</label>
                        <input type="text" wire:model="name"
                            class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Kaina (€/mėn)</label>
                        <input type="number" wire:model="price" step="0.01" min="0"
                            class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Sąskaitų limitas (tuščia =
                            neribota)</label>
                        <input type="number" wire:model="invoice_limit" min="0"
                            class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0"
                            placeholder="Neribota">
                    </div>

                    <div class="space-y-3">
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" wire:model="pdf_export"
                                class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-violet-500">
                            <span class="text-slate-300">PDF eksportas</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" wire:model="client_portal"
                                class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-violet-500">
                            <span class="text-slate-300">Kliento portalas</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" wire:model="custom_branding"
                                class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-violet-500">
                            <span class="text-slate-300">Custom branding</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" wire:model="api_access"
                                class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-violet-500">
                            <span class="text-slate-300">API prieiga</span>
                        </label>
                        <label class="flex items-center space-x-3 cursor-pointer">
                            <input type="checkbox" wire:model="email_reminders"
                                class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-violet-500">
                            <span class="text-slate-300">El. pašto priminimai</span>
                        </label>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="px-4 py-2 text-slate-300 hover:text-white">Atšaukti</button>
                        <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white rounded-xl font-medium">Išsaugoti</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>