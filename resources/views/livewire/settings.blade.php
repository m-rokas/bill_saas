<div>
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <h1 class="text-2xl font-bold text-white">Nustatymai</h1>
            <p class="text-slate-400 mt-1">Valdykite savo įmonės duomenis ir branding</p>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
                {{ session('message') }}
            </div>
        @endif

        <form wire:submit="save" class="space-y-6">
            <!-- Company Info -->
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white">Įmonės duomenys</h2>
                <p class="text-sm text-slate-400 -mt-4">Šie duomenys bus rodomi sąskaitose ir pasiūlymuose</p>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-300 mb-2">Įmonės pavadinimas</label>
                        <input type="text" wire:model="company_name"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="UAB Jūsų Įmonė">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-slate-300 mb-2">Adresas</label>
                        <textarea wire:model="company_address" rows="2"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="Gatvė 1, Miestas, LT-12345"></textarea>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Įmonės kodas</label>
                        <input type="text" wire:model="company_code"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="123456789">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">PVM kodas</label>
                        <input type="text" wire:model="vat_code"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="LT123456789">
                    </div>
                </div>
            </div>

            <!-- Bank Info -->
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white">Banko duomenys</h2>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Banko pavadinimas</label>
                        <input type="text" wire:model="bank_name"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="Swedbank">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Sąskaitos numeris</label>
                        <input type="text" wire:model="bank_account"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="LT12 3456 7890 1234 5678">
                    </div>
                </div>
            </div>

            <!-- Contact Info -->
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white">Kontaktai</h2>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Telefonas</label>
                        <input type="text" wire:model="phone"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="+370 600 00000">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">El. paštas</label>
                        <input type="email" wire:model="email"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="info@jusuimone.lt">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Svetainė</label>
                        <input type="text" wire:model="website"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="www.jusuimone.lt">
                    </div>
                </div>
            </div>

            <!-- Branding (Business Plan) -->
            @if(auth()->user()->canCustomizeBranding())
                <div
                    class="bg-gradient-to-br from-amber-500/10 to-orange-500/10 rounded-2xl border border-amber-500/30 p-6 space-y-6">
                    <div class="flex items-center space-x-2">
                        <h2 class="text-lg font-semibold text-white">Branding</h2>
                        <span
                            class="px-2 py-0.5 text-xs font-semibold rounded-full bg-gradient-to-r from-amber-500 to-orange-500 text-white">Business</span>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Logo</label>
                            <input type="file" wire:model="logo" accept="image/*"
                                class="w-full text-slate-400 file:mr-4 file:py-2 file:px-4 file:rounded-xl file:border-0 file:text-sm file:font-medium file:bg-violet-500/20 file:text-violet-400 hover:file:bg-violet-500/30">
                            @if($current_logo)
                                <img src="{{ $current_logo }}" alt="Logo" class="mt-4 h-16 object-contain">
                            @endif
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">Pagrindinė spalva</label>
                                <input type="color" wire:model="primary_color"
                                    class="w-full h-12 rounded-xl border border-slate-700/50 bg-slate-800/50 cursor-pointer">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">Akcentinė spalva</label>
                                <input type="color" wire:model="accent_color"
                                    class="w-full h-12 rounded-xl border border-slate-700/50 bg-slate-800/50 cursor-pointer">
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-gradient-to-br from-slate-800/30 to-slate-900/30 rounded-2xl border border-slate-700/30 p-6">
                    <div class="flex items-center justify-between">
                        <div>
                            <h2 class="text-lg font-semibold text-slate-400">Branding</h2>
                            <p class="text-sm text-slate-500">Atnaujinkite į Business planą, kad galėtumėte pritaikyti
                                logotipą ir spalvas</p>
                        </div>
                        <span class="px-3 py-1 text-xs font-semibold rounded-full bg-slate-700 text-slate-400">Business
                            Plan</span>
                    </div>
                </div>
            @endif

            <!-- Subscription Info -->
            <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Jūsų planas</h2>
                <div class="flex items-center justify-between mb-6">
                    <div>
                        <span
                            class="inline-block px-4 py-2 text-sm font-semibold rounded-full {{ auth()->user()->subscription_plan === 'business' ? 'bg-gradient-to-r from-amber-500 to-orange-500 text-white' : (auth()->user()->subscription_plan === 'pro' ? 'bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white' : 'bg-slate-700 text-slate-300') }}">
                            {{ auth()->user()->subscription_label }}
                        </span>
                        @if(auth()->user()->isFree())
                            <p class="text-sm text-slate-400 mt-2">Sukurta sąskaitų: {{ auth()->user()->invoice_count }}/3
                            </p>
                        @endif
                    </div>
                    @if(!auth()->user()->isBusiness())
                        <a href="#"
                            class="px-4 py-2 bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white rounded-xl text-sm font-medium hover:opacity-90 transition-opacity">
                            Atnaujinti planą
                        </a>
                    @endif
                </div>

                <!-- Feature List -->
                <div class="border-t border-slate-700/50 pt-4">
                    <h3 class="text-sm font-semibold text-slate-400 uppercase tracking-wider mb-3">Jūsų funkcijos</h3>
                    <div class="space-y-2">
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">Sąskaitos per mėnesį</span>
                            <span
                                class="font-semibold {{ auth()->user()->isFree() ? 'text-slate-400' : 'text-emerald-400' }}">
                                {{ auth()->user()->isFree() ? '3' : 'Neribota' }}
                            </span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">PDF eksportas</span>
                            <span class="text-emerald-400">✓ Taip</span>
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">Kliento portalas</span>
                            @if(auth()->user()->canAccessClientPortal())
                                <span class="text-emerald-400">✓ Taip</span>
                            @else
                                <span class="text-slate-500">✗ Pro+</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">Custom branding (logo, spalvos)</span>
                            @if(auth()->user()->canCustomizeBranding())
                                <span class="text-emerald-400">✓ Taip</span>
                            @else
                                <span class="text-slate-500">✗ Business</span>
                            @endif
                        </div>
                        <div class="flex items-center justify-between py-2">
                            <span class="text-slate-300">API prieiga</span>
                            @if(auth()->user()->canAccessApi())
                                <span class="text-emerald-400">✓ Taip</span>
                            @else
                                <span class="text-slate-500">✗ Business</span>
                            @endif
                        </div>
                    </div>
                </div>

                @if(auth()->user()->canAccessApi())
                    <!-- API Token Section -->
                    <div class="border-t border-slate-700/50 pt-4 mt-4">
                        <h3 class="text-sm font-semibold text-amber-400 uppercase tracking-wider mb-3">API Prieiga</h3>
                        <p class="text-sm text-slate-400 mb-3">Naudokite API raktą integracijoms su kitomis sistemomis.</p>
                        <div class="flex items-center space-x-2">
                            <input type="text" readonly
                                value="billsaas_{{ auth()->id() }}_{{ substr(md5(auth()->user()->email), 0, 16) }}"
                                class="flex-1 bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2 text-slate-300 font-mono text-sm">
                            <button
                                onclick="navigator.clipboard.writeText('billsaas_{{ auth()->id() }}_{{ substr(md5(auth()->user()->email), 0, 16) }}')"
                                class="px-4 py-2 bg-amber-500/20 text-amber-400 border border-amber-500/30 hover:bg-amber-500/30 rounded-xl transition-colors text-sm">
                                Kopijuoti
                            </button>
                        </div>
                        <p class="text-xs text-slate-500 mt-2">Endpoint: {{ url('/api/v1') }}</p>
                    </div>
                @endif
            </div>

            <div class="flex justify-end">
                <button type="submit" class="btn-gradient px-6 py-3 rounded-xl text-white font-medium"
                    style="background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);">
                    Išsaugoti nustatymus
                </button>
            </div>
        </form>
    </div>
</div>