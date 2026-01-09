<div>
    <div class="max-w-4xl mx-auto">
        <div class="flex items-center justify-between mb-8">
            <div>
                <a href="{{ route('proposals.index') }}"
                    class="inline-flex items-center text-slate-400 hover:text-white mb-4 transition-colors">
                    <svg class="w-5 h-5 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Grįžti
                </a>
                <h1 class="text-2xl font-bold text-white">{{ $proposal->title }}</h1>
                <p class="text-slate-400">{{ $proposal->number }}</p>
            </div>
            <div class="flex items-center space-x-3">
                @if($proposal->status === 'draft' || $proposal->status === 'sent')
                    <button wire:click="markAsAccepted"
                        class="px-4 py-2 bg-emerald-500/20 text-emerald-400 border border-emerald-500/30 hover:bg-emerald-500/30 rounded-xl transition-colors">Priimtas</button>
                    <button wire:click="markAsRejected"
                        class="px-4 py-2 bg-red-500/20 text-red-400 border border-red-500/30 hover:bg-red-500/30 rounded-xl transition-colors">Atmestas</button>
                @endif
                @if($proposal->status === 'accepted')
                    <button wire:click="convertToInvoice"
                        class="btn-gradient px-4 py-2 rounded-xl text-white flex items-center">
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                        </svg>
                        Konvertuoti į sąskaitą
                    </button>
                @endif
                <a href="{{ route('portal.proposal.pdf', $proposal->uuid) }}" target="_blank"
                    class="px-4 py-2 bg-slate-700/50 text-white hover:bg-slate-700 rounded-xl transition-colors flex items-center">
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                    PDF
                </a>
                <a href="{{ route('proposals.edit', $proposal) }}"
                    class="px-4 py-2 bg-slate-700/50 text-white hover:bg-slate-700 rounded-xl transition-colors">Redaguoti</a>
            </div>
        </div>

        @if(session()->has('message'))
            <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
                {{ session('message') }}
            </div>
        @endif
        @if(session()->has('error'))
            <div class="mb-6 p-4 bg-red-500/20 border border-red-500/30 rounded-xl text-red-400">{{ session('error') }}
            </div>
        @endif

        <div class="bg-white rounded-2xl overflow-hidden shadow-2xl">
            <div class="p-8">
                <div class="flex justify-between items-start mb-8">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">KOMERCINIS PASIŪLYMAS</h2>
                        <p class="text-gray-500">Nr. {{ $proposal->number }}</p>
                    </div>
                    <span
                        class="inline-block px-4 py-2 text-sm font-semibold rounded-full status-{{ $proposal->status }}">{{ $proposal->status_label }}</span>
                </div>

                <div class="grid grid-cols-2 gap-8 mb-8">
                    <div>
                        <h3 class="text-sm font-semibold text-gray-400 uppercase tracking-wider mb-2">Klientas</h3>
                        <p class="text-lg font-medium text-gray-900">{{ $proposal->client->display_name }}</p>
                        @if($proposal->client->email)
                        <p class="text-gray-600">{{ $proposal->client->email }}</p>@endif
                    </div>
                    <div class="text-right">
                        <p class="text-sm text-gray-400">Galioja iki</p>
                        <p class="text-gray-900 font-medium">{{ $proposal->valid_until?->format('Y-m-d') ?? '-' }}</p>
                    </div>
                </div>

                <table class="w-full mb-8">
                    <thead>
                        <tr class="border-b-2 border-gray-200">
                            <th class="py-3 text-left text-sm font-semibold text-gray-400 uppercase">Aprašymas</th>
                            <th class="py-3 text-right text-sm font-semibold text-gray-400 uppercase">Kiekis</th>
                            <th class="py-3 text-right text-sm font-semibold text-gray-400 uppercase">Kaina</th>
                            <th class="py-3 text-right text-sm font-semibold text-gray-400 uppercase">Suma</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100">
                        @foreach($proposal->lineItems as $item)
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

                <div class="flex justify-end">
                    <div class="w-72">
                        <div class="flex justify-between py-2"><span class="text-gray-500">Suma be PVM:</span><span
                                class="text-gray-900">€{{ number_format($proposal->subtotal, 2) }}</span></div>
                        <div class="flex justify-between py-2"><span class="text-gray-500">PVM
                                ({{ $proposal->tax_rate }}%):</span><span
                                class="text-gray-900">€{{ number_format($proposal->tax_amount, 2) }}</span></div>
                        <div class="flex justify-between py-3 border-t-2 border-gray-200 font-bold text-lg"><span
                                class="text-gray-900">Viso:</span><span
                                class="text-violet-600">€{{ number_format($proposal->total, 2) }}</span></div>
                    </div>
                </div>

                @if($proposal->notes)
                    <div class="mt-8 pt-6 border-t border-gray-200">
                        <h3 class="text-sm font-semibold text-gray-400 uppercase mb-2">Pastabos</h3>
                        <p class="text-gray-600">{{ $proposal->notes }}</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>