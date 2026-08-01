<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tickets</h2>
    </x-slot>
    @if ($errors->any())
        <div class="max-w-2xl mx-auto mt-4 p-4 bg-red-100 dark:bg-red-900 text-red-800 dark:text-red-200 rounded-md">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <div class="flex justify-between items-center mb-6">
                <h1 class="text-lg font-medium text-gray-900 dark:text-gray-100">Tous les tickets</h1>
                <a href="{{ route('tickets.create') }}"
                   class="inline-flex items-center px-4 py-2 bg-indigo-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-indigo-700">
                    Créer un nouveau tiquet
                </a>
            </div>

            @if (session('success'))
                <div class="mb-4 p-4 bg-green-100 dark:bg-green-900 text-green-800 dark:text-green-200 rounded-md">
                    {{ session('success') }}
                </div>
            @endif

            <div class="space-y-4">
                @forelse ($tickets as $ticket)
                    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
                        <div class="flex justify-between items-start">
                            <div>
                                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                    <a href="{{ route('tickets.show', $ticket) }}" class="hover:underline">
                                        <span class="text-gray-400 dark:text-gray-500 font-normal">
                                            #{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                                        </span>
                                        {{ $ticket->title }}
                                    </a>
                                </h3>
                                <p class="text-xs text-gray-500 dark:text-gray-400 mt-1">
                                    {{ $ticket->creator->displayName() ?? $ticket->creator->matricule }}
                                    <span class="mx-1">&mdash;</span>
                                    {{ $ticket->creator->matricule }}
                                </p>
                            </div>

                            <div class="flex items-center gap-2 flex-shrink-0">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ badge_color($ticket->category->color) }}">
                                    <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                                    {{ $ticket->category->label ?? $ticket->category->name }}
                                </span>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ badge_color($ticket->status->color) }}">
                                    <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                                    {{ $ticket->status->label ?? $ticket->status->name }}
                                </span>
                            </div>
                        </div>

                        <p class="text-sm text-gray-700 dark:text-gray-300 mt-3">
                            {{ Str::limit($ticket->content, 150) }}
                        </p>

                        @if ($ticket->misc)
                            <a href="{{ asset('storage/' . $ticket->misc) }}" target="_blank"
                            class="inline-block mt-3 text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                🧷 Voir la pièce jointe
                            </a>
                        @endif

                        @php $authUser = auth()->user(); @endphp

                        <div class="flex justify-end items-center gap-2 mt-4">
                            @if ($authUser->isStaff() || $authUser->isAdmin())
                                @if (! $ticket->handled_by)
                                    <form method="POST" action="{{ route('tickets.takeCharge', $ticket) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button type="submit"
                                            class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                                            Prendre en charge
                                        </button>
                                    </form>
                                @endif

                                <form method="POST" action="{{ route('tickets.cancel', $ticket) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1.5 text-xs font-semibold text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700 rounded-md hover:bg-red-50 dark:hover:bg-red-900/30">
                                        Annuler
                                    </button>
                                </form>
                            @elseif ($ticket->created_by === $authUser->id)
                                <form method="POST" action="{{ route('tickets.cancel', $ticket) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit"
                                        class="px-3 py-1.5 text-xs font-semibold text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700 rounded-md hover:bg-red-50 dark:hover:bg-red-900/30">
                                        Annuler
                                    </button>
                                </form>
                            @endif

                            <a href="{{ route('tickets.edit', $ticket) }}"
                            class="px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                                Modifier
                            </a>

                            <a href="{{ route('tickets.show', $ticket) }}"
                            class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                                Répondre
                            </a>
                        </div>
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">Aucun ticket pour le moment.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>