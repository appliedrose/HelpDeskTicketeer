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

            {{-- Filter bar --}}
            <div x-data="{
                    selectedCategories: {{ Js::from(array_values((array) request('category', []))) }},
                    statusFilter: @js(request('status')),
                    loading: false,
                    async applyFilters() {
                        this.loading = true;
                        const params = new URLSearchParams();
                        if (this.statusFilter) params.set('status', this.statusFilter);
                        this.selectedCategories.forEach(c => params.append('category[]', c));
                        const fetchUrl = '{{ route('tickets.index') }}?' + params.toString() + '&ajax=1';
                        const cleanUrl = '{{ route('tickets.index') }}?' + params.toString();
                        const res = await fetch(fetchUrl);
                        document.getElementById('ticket-list').innerHTML = await res.text();
                        window.history.pushState({}, '', cleanUrl);
                        this.loading = false;
                    },
                    setStatus(name) {
                        this.statusFilter = (this.statusFilter === name) ? null : name;
                        this.applyFilters();
                    }
                 }"
                 class="flex flex-wrap items-center justify-between gap-3 mb-6 pb-4 border-b border-gray-200 dark:border-gray-700">

                {{-- Segmented status control --}}
                <div class="inline-flex rounded-full bg-gray-100 dark:bg-gray-700 divide-x divide-gray-300 dark:divide-gray-600 overflow-hidden">
                    <button type="button" @click="setStatus(null)"
                        :class="!statusFilter ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                        class="px-4 py-1.5 text-xs font-semibold transition">
                        Tous
                    </button>
                    @foreach ($statuses as $status)
                        <button type="button" @click="setStatus('{{ $status->name }}')"
                            :class="statusFilter === '{{ $status->name }}' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                            class="px-4 py-1.5 text-xs font-semibold transition">
                            {{ $status->label ?? $status->name }}
                        </button>
                    @endforeach
                </div>

                {{-- Category multi-select combobox --}}
                <div class="relative" x-data="{ open: false }" @click.outside="open = false">
                    <button type="button" @click="open = !open"
                        class="inline-flex items-center gap-1.5 px-4 py-1.5 rounded-full text-xs font-semibold bg-gray-100 dark:bg-gray-700 text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                        Catégories
                        <span x-show="selectedCategories.length > 0"
                              x-text="selectedCategories.length"
                              class="px-1.5 py-0.5 rounded-full bg-indigo-600 text-white text-[10px] leading-none"></span>
                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" />
                        </svg>
                    </button>

                    <div x-show="open" x-cloak
                         class="absolute right-0 mt-2 w-60 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-lg shadow-lg z-20 p-3">

                        <div class="space-y-2 max-h-52 overflow-y-auto px-1">
                            @foreach ($categories as $category)
                                <label class="flex items-center gap-2 text-sm text-gray-700 dark:text-gray-300 cursor-pointer">
                                    <input type="checkbox" value="{{ $category->name }}"
                                        x-model="selectedCategories"
                                        @change="applyFilters()"
                                        class="w-4 h-4 flex-shrink-0 rounded border-gray-300 dark:border-gray-600 text-indigo-600 focus:ring-indigo-500">
                                    {{ $category->label ?? $category->name }}
                                </label>
                            @endforeach
                        </div>

                        <div class="flex justify-between items-center mt-3 pt-3 border-t border-gray-100 dark:border-gray-700">
                            <button type="button" @click="selectedCategories = []; applyFilters()"
                                class="text-xs text-gray-500 dark:text-gray-400 hover:underline">
                                Effacer
                            </button>
                            <span x-show="loading" class="text-xs text-gray-400">Chargement...</span>
                        </div>
                    </div>
                </div>

            </div>

            <div id="ticket-list" class="space-y-4">
                @include('tickets.partials._list')
            </div>

        </div>
    </div>
</x-app-layout>