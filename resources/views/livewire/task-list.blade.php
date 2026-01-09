<div>
    <!-- Header -->
    <div class="flex items-center justify-between mb-8">
        <div>
            <h1 class="text-2xl font-bold text-white">Užduotys</h1>
            <p class="text-slate-400 mt-1">Valdykite savo ir klientų užduotis</p>
        </div>
        <button wire:click="$set('showModal', true)"
            class="flex items-center space-x-2 px-4 py-3 bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white rounded-xl font-medium hover:opacity-90 transition-opacity">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
            </svg>
            <span>Nauja užduotis</span>
        </button>
    </div>

    @if(session()->has('message'))
        <div class="mb-6 p-4 bg-emerald-500/20 border border-emerald-500/30 rounded-xl text-emerald-400">
            {{ session('message') }}
        </div>
    @endif

    <!-- Stats -->
    <div class="grid grid-cols-3 gap-4 mb-8">
        <div class="bg-slate-800/50 rounded-xl p-4 border border-slate-700/50">
            <p class="text-slate-400 text-sm">Visos užduotys</p>
            <p class="text-2xl font-bold text-white">{{ $stats['total'] }}</p>
        </div>
        <div class="bg-amber-500/10 rounded-xl p-4 border border-amber-500/20">
            <p class="text-amber-400 text-sm">Laukia</p>
            <p class="text-2xl font-bold text-amber-300">{{ $stats['pending'] }}</p>
        </div>
        <div class="bg-red-500/10 rounded-xl p-4 border border-red-500/20">
            <p class="text-red-400 text-sm">Vėluoja</p>
            <p class="text-2xl font-bold text-red-300">{{ $stats['overdue'] }}</p>
        </div>
    </div>

    <!-- Filters -->
    <div class="flex gap-4 mb-6">
        <div class="flex bg-slate-800/50 rounded-xl p-1">
            <button wire:click="$set('filter', 'pending')"
                class="px-4 py-2 rounded-lg text-sm transition-colors {{ $filter === 'pending' ? 'bg-violet-500 text-white' : 'text-slate-400 hover:text-white' }}">Laukia</button>
            <button wire:click="$set('filter', 'completed')"
                class="px-4 py-2 rounded-lg text-sm transition-colors {{ $filter === 'completed' ? 'bg-violet-500 text-white' : 'text-slate-400 hover:text-white' }}">Baigtos</button>
            <button wire:click="$set('filter', 'all')"
                class="px-4 py-2 rounded-lg text-sm transition-colors {{ $filter === 'all' ? 'bg-violet-500 text-white' : 'text-slate-400 hover:text-white' }}">Visos</button>
        </div>
        <select wire:model.live="priority"
            class="bg-slate-800/50 border border-slate-700/50 rounded-xl px-4 py-2 text-white text-sm">
            <option value="">Visi prioritetai</option>
            <option value="high">Aukštas</option>
            <option value="medium">Vidutinis</option>
            <option value="low">Žemas</option>
        </select>
    </div>

    <!-- Tasks List -->
    <div class="space-y-3">
        @forelse($tasks as $task)
            <div
                class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-xl border border-slate-700/50 p-4 {{ $task->is_completed ? 'opacity-60' : '' }}">
                <div class="flex items-start gap-4">
                    <button wire:click="toggleComplete({{ $task->id }})"
                        class="mt-1 w-6 h-6 rounded-full border-2 flex items-center justify-center transition-colors {{ $task->is_completed ? 'bg-emerald-500 border-emerald-500' : 'border-slate-500 hover:border-violet-500' }}">
                        @if($task->is_completed)
                            <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                            </svg>
                        @endif
                    </button>
                    <div class="flex-1">
                        <div class="flex items-center gap-3 mb-1">
                            <h3
                                class="text-white font-medium {{ $task->is_completed ? 'line-through text-slate-400' : '' }}">
                                {{ $task->title }}</h3>
                            <span
                                class="px-2 py-0.5 rounded-full text-xs font-medium {{ $task->priority_color }}">{{ $task->priority_label }}</span>
                            @if($task->is_overdue)
                                <span
                                    class="px-2 py-0.5 rounded-full text-xs font-medium bg-red-500/20 text-red-400">Vėluoja</span>
                            @endif
                        </div>
                        @if($task->description)
                            <p class="text-slate-400 text-sm mb-2">{{ $task->description }}</p>
                        @endif
                        <div class="flex items-center gap-4 text-xs text-slate-500">
                            @if($task->due_date)
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    {{ $task->due_date->format('Y-m-d') }}
                                </span>
                            @endif
                            @if($task->client)
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                                    </svg>
                                    {{ $task->client->name }}
                                </span>
                            @endif
                        </div>
                    </div>
                    <button wire:click="deleteTask({{ $task->id }})" wire:confirm="Ar tikrai norite ištrinti?"
                        class="p-2 text-slate-400 hover:text-red-400 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>
        @empty
            <div class="text-center py-12 text-slate-400">
                <svg class="w-16 h-16 mx-auto mb-4 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4" />
                </svg>
                <p>Nėra užduočių</p>
            </div>
        @endforelse
    </div>

    <!-- Create Modal -->
    @if($showModal)
        <div class="fixed inset-0 bg-black/50 flex items-center justify-center z-50"
            wire:click.self="$set('showModal', false)">
            <div class="bg-slate-800 rounded-2xl p-6 w-full max-w-md border border-slate-700">
                <h2 class="text-xl font-bold text-white mb-6">Nauja užduotis</h2>

                <form wire:submit="createTask" class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Pavadinimas *</label>
                        <input type="text" wire:model="title"
                            class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0"
                            placeholder="Ką reikia padaryti?">
                        @error('title') <span class="text-red-400 text-sm">{{ $message }}</span> @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Aprašymas</label>
                        <textarea wire:model="description" rows="3"
                            class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white focus:border-violet-500 focus:ring-0"
                            placeholder="Papildomi detalės..."></textarea>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Prioritetas</label>
                            <select wire:model="priority_form"
                                class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white">
                                <option value="low">Žemas</option>
                                <option value="medium">Vidutinis</option>
                                <option value="high">Aukštas</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">Terminas</label>
                            <input type="date" wire:model="due_date"
                                class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-slate-300 mb-2">Klientas (nebūtina)</label>
                        <select wire:model="client_id"
                            class="w-full bg-slate-700/50 border border-slate-600/50 rounded-xl px-4 py-3 text-white">
                            <option value="">Pasirinkti...</option>
                            @foreach($clients as $client)
                                <option value="{{ $client->id }}">{{ $client->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex justify-end space-x-3 pt-4">
                        <button type="button" wire:click="$set('showModal', false)"
                            class="px-4 py-2 text-slate-300 hover:text-white">Atšaukti</button>
                        <button type="submit"
                            class="px-6 py-2 bg-gradient-to-r from-violet-500 to-fuchsia-500 text-white rounded-xl font-medium">Sukurti</button>
                    </div>
                </form>
            </div>
        </div>
    @endif
</div>