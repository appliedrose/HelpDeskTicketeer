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
                            <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                                <a href="{{ route('tickets.show', $ticket) }}" class="hover:underline">
                                    {{ $ticket->title }}
                                </a>
                            </h3>
                            <span class="text-xs px-2 py-1 rounded-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-300">
                                {{ $ticket->status->label ?? $ticket->status->name ?? '—' }}
                            </span>
                        </div>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
                            Catégorie : {{ $ticket->category->label ?? $ticket->category->name ?? '—' }}
                        </p>

                        <p class="text-sm text-gray-700 dark:text-gray-300 mt-3">
                            {{ Str::limit($ticket->content, 150) }}
                        </p>

                        @if ($ticket->misc)
                            <a href="{{ asset('storage/' . $ticket->misc) }}" target="_blank"
                               class="inline-block mt-3 text-sm text-indigo-600 dark:text-indigo-400 hover:underline">
                                📎 Voir la pièce jointe
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-gray-500 dark:text-gray-400">Aucun ticket pour le moment.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>