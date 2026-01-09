<div>
    <div class="max-w-2xl mx-auto">
        <!-- Header -->
        <div class="mb-8">
            <a href="{{ route('clients.index') }}"
                class="inline-flex items-center text-slate-400 hover:text-white mb-4 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Grįžti į sąrašą
            </a>
            <h1 class="text-2xl font-bold text-white">{{ $editing ? 'Redaguoti klientą' : 'Naujas klientas' }}</h1>
        </div>

        <!-- Form -->
        <form wire:submit="save" class="space-y-6">
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white mb-4">Pagrindiniai duomenys</h2>

                <!-- Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Vardas / Pavardė *</label>
                    <input type="text" wire:model="name"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                        placeholder="Jonas Jonaitis">
                    @error('name') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Email -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">El. paštas</label>
                    <input type="email" wire:model="email"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                        placeholder="jonas@pavyzdys.lt">
                    @error('email') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <!-- Phone -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Telefonas</label>
                    <input type="text" wire:model="phone"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                        placeholder="+370 600 00000">
                    @error('phone') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white mb-4">Įmonės duomenys</h2>

                <!-- Company Name -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Įmonės pavadinimas</label>
                    <input type="text" wire:model="company_name"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                        placeholder="UAB Pavyzdys">
                    @error('company_name') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>

                <div class="grid grid-cols-2 gap-4">
                    <!-- Company Code -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Įmonės kodas</label>
                        <input type="text" wire:model="company_code"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="123456789">
                        @error('company_code') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- VAT Code -->
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">PVM kodas</label>
                        <input type="text" wire:model="vat_code"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="LT123456789">
                        @error('vat_code') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>

                <!-- Address -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Adresas</label>
                    <textarea wire:model="address" rows="2"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                        placeholder="Gatvė 1, Miestas, LT-12345"></textarea>
                    @error('address') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white mb-4">Banko duomenys</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Banko pavadinimas</label>
                        <input type="text" wire:model="bank_name"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="Swedbank, SEB, Luminor...">
                        @error('bank_name') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Sąskaitos numeris (IBAN)</label>
                        <input type="text" wire:model="bank_account"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                            placeholder="LT12 3456 7890 1234 5678">
                        @error('bank_account') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6">
                <h2 class="text-lg font-semibold text-white mb-4">Papildoma informacija</h2>

                <!-- Notes -->
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">Pastabos</label>
                    <textarea wire:model="notes" rows="3"
                        class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0"
                        placeholder="Papildomos pastabos apie klientą..."></textarea>
                    @error('notes') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Actions -->
            <div class="flex items-center justify-end space-x-4">
                <a href="{{ route('clients.index') }}"
                    class="px-6 py-3 text-slate-300 hover:text-white transition-colors">
                    Atšaukti
                </a>
                <button type="submit" class="btn-gradient px-6 py-3 rounded-xl text-white font-medium">
                    {{ $editing ? 'Išsaugoti' : 'Sukurti klientą' }}
                </button>
            </div>
        </form>
    </div>
</div>