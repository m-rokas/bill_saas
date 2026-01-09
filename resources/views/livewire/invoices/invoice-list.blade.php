<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Sąskaitos</h1>
            <p class="text-slate-400 mt-1">Valdykite savo sąskaitas faktūras</p>
        </div>
        <a href="{{ route('invoices.create') }}"
            class="btn-gradient px-6 py-3 rounded-xl text-white font-medium flex items-center space-x-2">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Nauja sąskaita</span>
        </a>
    </div>

    @if(session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
            {{ session('message') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="flex flex-col md:flex-row gap-4 mb-6">
        <div class="flex-1 relative">
            <input type="text" wire:model.live.debounce.300ms="search" placeholder="Ieškoti pagal numerį ar klientą..."
                class="w-full bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 pl-12 text-white placeholder-slate-400 focus:border-violet-500 focus:ring-0">
            <svg class="w-5 h-5 text-slate-400 absolute left-4 top-1/2 -translate-y-1/2" fill="none"
                stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z" />
            </svg>
        </div>
        <select wire:model.live="status"
            class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0">
            <option value="">Visi statusai</option>
            <option value="draft">Juodraštis</option>
            <option value="sent">Išsiųsta</option>
            <option value="paid">Apmokėta</option>
            <option value="overdue">Vėluojama</option>
        </select>
    </div>

    <!-- Invoices Table -->
    <div
        class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-2xl border border-slate-700/50 overflow-hidden">
        <table class="w-full">
            <thead class="bg-slate-800/50">
                <tr>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        Numeris</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        Klientas</th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Data
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">Suma
                    </th>
                    <th class="px-6 py-4 text-left text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        Statusas</th>
                    <th class="px-6 py-4 text-right text-xs font-semibold text-slate-400 uppercase tracking-wider">
                        Veiksmai</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-700/50">
                @forelse($invoices as $invoice)
                    <tr class="table-row-hover">
                        <td class="px-6 py-4">
                            <a href="{{ route('invoices.show', $invoice) }}"
                                class="text-sm font-medium text-violet-400 hover:text-violet-300">
                                {{ $invoice->number }}
                            </a>
                        </td>
                        <td class="px-6 py-4">
                            <div class="flex items-center">
                                <div class="w-8 h-8 bg-slate-700/50 rounded-lg flex items-center justify-center mr-3">
                                    <span
                                        class="text-xs font-medium text-slate-300">{{ substr($invoice->client->name ?? 'N', 0, 2) }}</span>
                                </div>
                                <span
                                    class="text-sm text-slate-300">{{ $invoice->client->display_name ?? 'Nėra kliento' }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <div>
                                <p class="text-sm text-slate-300">{{ $invoice->issue_date->format('Y-m-d') }}</p>
                                <p class="text-xs text-slate-500">iki {{ $invoice->due_date->format('Y-m-d') }}</p>
                            </div>
                        </td>
                        <td class="px-6 py-4">
                            <span class="text-sm font-semibold text-white">€{{ number_format($invoice->total, 2) }}</span>
                        </td>
                        <td class="px-6 py-4">
                            <span
                                class="inline-block px-3 py-1 text-xs font-medium rounded-full status-{{ $invoice->status }}">
                                {{ $invoice->status_label }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex items-center justify-end space-x-2">
                                @if($invoice->status === 'sent' || $invoice->status === 'overdue')
                                    <button wire:click="markAsPaid({{ $invoice->id }})"
                                        class="p-2 text-emerald-400 hover:bg-emerald-500/10 rounded-lg transition-colors"
                                        title="Pažymėti kaip apmokėtą">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M5 13l4 4L19 7" />
                                        </svg>
                                    </button>
                                @endif
                                <a href="{{ route('invoices.show', $invoice) }}"
                                    class="p-2 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                                    </svg>
                                </a>
                                <a href="{{ route('invoices.edit', $invoice) }}"
                                    class="p-2 text-slate-400 hover:text-white hover:bg-slate-700/50 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                                    </svg>
                                </a>
                                <button wire:click="confirmDelete({{ $invoice->id }})"
                                    class="p-2 text-slate-400 hover:text-red-400 hover:bg-red-500/10 rounded-lg transition-colors">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center">
                            <div class="flex flex-col items-center">
                                <svg class="w-12 h-12 text-slate-600 mb-4" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="text-slate-400">Sąskaitų nerasta</p>
                                <a href="{{ route('invoices.create') }}" class="mt-4 text-violet-400 hover:text-violet-300">
                                    Sukurti pirmą sąskaitą →
                                </a>
                            </div>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $invoices->links() }}
    </div>

    <!-- Delete Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 bg-black/50 backdrop-blur-sm z-50 flex items-center justify-center"
            wire:click.self="$set('showDeleteModal', false)">
            <div class="bg-slate-800 rounded-2xl p-6 max-w-md w-full mx-4 border border-slate-700/50">
                <h3 class="text-lg font-semibold text-white mb-2">Ištrinti sąskaitą?</h3>
                <p class="text-slate-400 mb-6">Ar tikrai norite ištrinti šią sąskaitą? Šis veiksmas negrįžtamas.</p>
                <div class="flex justify-end space-x-3">
                    <button wire:click="$set('showDeleteModal', false)"
                        class="px-4 py-2 text-slate-300 hover:text-white hover:bg-slate-700 rounded-xl transition-colors">
                        Atšaukti
                    </button>
                    <button wire:click="delete"
                        class="px-4 py-2 bg-red-500 hover:bg-red-600 text-white rounded-xl transition-colors">
                        Ištrinti
                    </button>
                </div>
            </div>
        </div>
    @endif
</div>