<div>
    <div class="max-w-2xl mx-auto">
        <div class="mb-8">
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center text-slate-400 hover:text-white mb-4 transition-colors">
                <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Grįžti
            </a>
            <h1 class="text-2xl font-bold text-white">Redaguoti vartotoją</h1>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
                {{ session('message') }}</div>
        @endif

        <form wire:submit="save" class="space-y-6">
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white">Vartotojo informacija</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Vardas</label>
                        <input type="text" wire:model="name"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                        @error('name') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">El. paštas</label>
                        <input type="email" wire:model="email"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                        @error('email') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>
                </div>
            </div>

            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 p-6 space-y-6">
                <h2 class="text-lg font-semibold text-white">Planas ir teisės</h2>

                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Planas</label>
                        <select wire:model="subscription_plan"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                            <option value="free">Free</option>
                            <option value="pro">Pro</option>
                            <option value="business">Business</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Sąskaitų skaičius (Free
                            plane)</label>
                        <input type="number" wire:model="invoice_count" min="0"
                            class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
                    </div>
                </div>

                <div>
                    <label class="flex items-center space-x-3 cursor-pointer">
                        <input type="checkbox" wire:model="is_admin"
                            class="w-5 h-5 rounded border-slate-600 bg-slate-700 text-violet-500 focus:ring-violet-500">
                        <span class="text-slate-300">Administratorius</span>
                    </label>
                    <p class="text-sm text-slate-500 mt-1">Administratorius gali valdyti visus vartotojus ir planus</p>
                </div>
            </div>

            <div class="flex justify-end space-x-4">
                <a href="{{ route('admin.users.index') }}"
                    class="px-6 py-3 text-slate-300 hover:text-white">Atšaukti</a>
                <button type="submit" class="btn-gradient px-6 py-3 rounded-xl text-white font-medium"
                    style="background: linear-gradient(135deg, #8b5cf6 0%, #d946ef 100%);">Išsaugoti</button>
            </div>
        </form>
    </div>
</div>