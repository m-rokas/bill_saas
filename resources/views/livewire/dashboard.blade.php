<div>
    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <!-- Total Revenue -->
        <div
            class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border border-slate-700/50 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Gautos pajamos</p>
                    <p class="text-2xl font-bold text-white mt-1">€{{ number_format($stats['total_revenue'], 2) }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-br from-emerald-500/20 to-emerald-600/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            <div class="mt-4 flex items-center text-sm">
                <span class="text-emerald-400">+{{ $stats['paid_invoices'] }}</span>
                <span class="text-slate-500 ml-1">apmokėtos sąskaitos</span>
            </div>
        </div>

        <!-- Pending Revenue -->
        <div
            class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border border-slate-700/50 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Laukiama gauti</p>
                    <p class="text-2xl font-bold text-white mt-1">€{{ number_format($stats['pending_revenue'], 2) }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-br from-amber-500/20 to-amber-600/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-amber-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                </div>
            </div>
            @if($stats['overdue_invoices'] > 0)
                <div class="mt-4 flex items-center text-sm">
                    <span class="text-red-400">{{ $stats['overdue_invoices'] }}</span>
                    <span class="text-slate-500 ml-1">vėluojančios</span>
                </div>
            @endif
        </div>

        <!-- Total Clients -->
        <div
            class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border border-slate-700/50 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Klientai</p>
                    <p class="text-2xl font-bold text-white mt-1">{{ $stats['total_clients'] }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-br from-blue-500/20 to-blue-600/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>

        <!-- Total Invoices -->
        <div
            class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl p-6 border border-slate-700/50 card-hover">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-slate-400">Sąskaitos</p>
                    <p class="text-2xl font-bold text-white mt-1">{{ $stats['total_invoices'] }}</p>
                </div>
                <div
                    class="w-12 h-12 bg-gradient-to-br from-violet-500/20 to-violet-600/20 rounded-xl flex items-center justify-center">
                    <svg class="w-6 h-6 text-violet-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-8">
        <a href="{{ route('invoices.create') }}"
            class="group bg-gradient-to-br from-violet-600/20 to-fuchsia-600/20 rounded-2xl p-6 border border-violet-500/30 hover:border-violet-500/50 transition-all duration-300 card-hover">
            <div class="flex items-center space-x-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-violet-500 to-fuchsia-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white">Nauja sąskaita</h3>
                    <p class="text-sm text-slate-400">Sukurti naują sąskaitą</p>
                </div>
            </div>
        </a>

        <a href="{{ route('proposals.create') }}"
            class="group bg-gradient-to-br from-blue-600/20 to-cyan-600/20 rounded-2xl p-6 border border-blue-500/30 hover:border-blue-500/50 transition-all duration-300 card-hover">
            <div class="flex items-center space-x-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-blue-500 to-cyan-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white">Naujas pasiūlymas</h3>
                    <p class="text-sm text-slate-400">Sukurti komercinį pasiūlymą</p>
                </div>
            </div>
        </a>

        <a href="{{ route('clients.create') }}"
            class="group bg-gradient-to-br from-emerald-600/20 to-teal-600/20 rounded-2xl p-6 border border-emerald-500/30 hover:border-emerald-500/50 transition-all duration-300 card-hover">
            <div class="flex items-center space-x-4">
                <div
                    class="w-14 h-14 bg-gradient-to-br from-emerald-500 to-teal-500 rounded-xl flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                    </svg>
                </div>
                <div>
                    <h3 class="text-lg font-semibold text-white">Naujas klientas</h3>
                    <p class="text-sm text-slate-400">Pridėti naują klientą</p>
                </div>
            </div>
        </a>
    </div>

    <!-- Recent Activity -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Recent Invoices -->
        <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50">
            <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Naujausios sąskaitos</h2>
                <a href="{{ route('invoices.index') }}"
                    class="text-sm text-violet-400 hover:text-violet-300 transition-colors">
                    Visos →
                </a>
            </div>
            <div class="p-4">
                @forelse($recentInvoices as $invoice)
                    <a href="{{ route('invoices.show', $invoice) }}"
                        class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-700/30 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-slate-700/50 rounded-lg flex items-center justify-center">
                                <span
                                    class="text-sm font-medium text-slate-300">{{ substr($invoice->client->name ?? 'N', 0, 2) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-white">{{ $invoice->number }}</p>
                                <p class="text-xs text-slate-400">{{ $invoice->client->display_name ?? 'Nėra kliento' }}</p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-white">€{{ number_format($invoice->total, 2) }}</p>
                            <span
                                class="inline-block px-2 py-0.5 text-xs font-medium rounded-full status-{{ $invoice->status }}">
                                {{ $invoice->status_label }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-8">
                        <p class="text-slate-400">Nėra sąskaitų</p>
                    </div>
                @endforelse
            </div>
        </div>

        <!-- Recent Proposals -->
        <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50">
            <div class="px-6 py-4 border-b border-slate-700/50 flex items-center justify-between">
                <h2 class="text-lg font-semibold text-white">Naujausi pasiūlymai</h2>
                <a href="{{ route('proposals.index') }}"
                    class="text-sm text-violet-400 hover:text-violet-300 transition-colors">
                    Visi →
                </a>
            </div>
            <div class="p-4">
                @forelse($recentProposals as $proposal)
                    <a href="{{ route('proposals.show', $proposal) }}"
                        class="flex items-center justify-between p-3 rounded-xl hover:bg-slate-700/30 transition-colors">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 bg-slate-700/50 rounded-lg flex items-center justify-center">
                                <span
                                    class="text-sm font-medium text-slate-300">{{ substr($proposal->client->name ?? 'N', 0, 2) }}</span>
                            </div>
                            <div>
                                <p class="text-sm font-medium text-white">{{ $proposal->title }}</p>
                                <p class="text-xs text-slate-400">{{ $proposal->client->display_name ?? 'Nėra kliento' }}
                                </p>
                            </div>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-semibold text-white">€{{ number_format($proposal->total, 2) }}</p>
                            <span
                                class="inline-block px-2 py-0.5 text-xs font-medium rounded-full status-{{ $proposal->status }}">
                                {{ $proposal->status_label }}
                            </span>
                        </div>
                    </a>
                @empty
                    <div class="text-center py-8">
                        <p class="text-slate-400">Nėra pasiūlymų</p>
                    </div>
                @endforelse
            </div>
        </div>
    </div>
</div>