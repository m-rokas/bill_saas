<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Vartotojų valdymas</h1>
            <p class="text-slate-400 mt-1">Valdykite vartotojų planus ir roles</p>
        </div>
    </div>

    @if(session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
            {{ session('message') }}
        </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-4 gap-4 mb-8">
        <div class="bg-slate-800/50 rounded-xl p-4 border border-slate-700/50">
            <p class="text-slate-400 text-sm">Viso vartotojų</p>
            <p class="text-2xl font-bold text-white">{{ $stats['total_users'] }}</p>
        </div>
        <div class="bg-slate-800/50 rounded-xl p-4 border border-slate-700/50">
            <p class="text-slate-400 text-sm">Free planas</p>
            <p class="text-2xl font-bold text-white">{{ $stats['free_users'] }}</p>
        </div>
        <div class="bg-violet-500/20 rounded-xl p-4 border border-violet-500/30">
            <p class="text-violet-400 text-sm">Pro planas</p>
            <p class="text-2xl font-bold text-violet-300">{{ $stats['pro_users'] }}</p>
        </div>
        <div class="bg-amber-500/20 rounded-xl p-4 border border-amber-500/30">
            <p class="text-amber-400 text-sm">Business planas</p>
            <p class="text-2xl font-bold text-amber-300">{{ $stats['business_users'] }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-4 mb-6">
        <div class="flex-1 relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Ieškoti pagal vardą ar el. paštą..."
                class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 pl-12 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <select wire:model.live="plan"
            class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
            <option value="">Visi planai</option>
            <option value="free">Free</option>
            <option value="pro">Pro</option>
            <option value="business">Business</option>
        </select>
    </div>

    <!-- Users Table -->
    <div
        class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-800/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase">Vartotojas</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase">Planas</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase">Sąskaitos</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase">Klientai</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase">Rolė</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase">Veiksmai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @foreach($users as $user)
                    <tr class="table-row-hover">
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div
                                    class="w-10 h-10 bg-gradient-to-br from-violet-500/20 to-fuchsia-500/20 rounded-lg flex items-center justify-center mr-3">
                                    <span
                                        class="text-sm font-semibold text-violet-400">{{ substr($user->name, 0, 2) }}</span>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-white">{{ $user->name }}</p>
                                    <p class="text-xs text-slate-400">{{ $user->email }}</p>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <select wire:change="changePlan({{ $user->id }}, $event.target.value)"
                                class="bg-slate-700/50 border border-slate-600/50 rounded-lg px-3 py-1.5 text-sm text-white focus:border-violet-500 focus:ring-0">
                                <option value="free" {{ $user->subscription_plan === 'free' ? 'selected' : '' }}>Free</option>
                                <option value="pro" {{ $user->subscription_plan === 'pro' ? 'selected' : '' }}>Pro</option>
                                <option value="business" {{ $user->subscription_plan === 'business' ? 'selected' : '' }}>
                                    Business</option>
                            </select>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-300">{{ $user->invoices_count }}</span>
                            @if($user->subscription_plan === 'free')
                                <span class="text-slate-500">/3</span>
                            @endif
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm text-slate-300">{{ $user->clients_count }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <button wire:click="toggleAdmin({{ $user->id }})"
                                class="px-3 py-1 rounded-full text-xs font-medium transition-colors {{ $user->is_admin ? 'bg-amber-500/20 text-amber-400 border border-amber-500/30' : 'bg-slate-700 text-slate-400' }}">
                                {{ $user->is_admin ? 'Admin' : 'Vartotojas' }}
                            </button>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <a href="{{ route('admin.users.edit', $user) }}"
                                class="p-2 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-lg transition-colors inline-block">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                </svg>
                            </a>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="mt-6">{{ $users->links() }}</div>
</div>