<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $ticket->title }}
            <span class="text-gray-400 dark:text-gray-500 font-normal">#{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}</span>
        </h2>
    </x-slot>

    @php
        $roleBadges = [
            'admin' => ['label' => 'Admin', 'class' => 'bg-purple-100 text-purple-800 dark:bg-purple-900 dark:text-purple-200'],
            'staff' => ['label' => 'Staff', 'class' => 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200'],
        ];
    @endphp

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="mb-6">
                <div class="flex items-baseline gap-3 flex-wrap">
                    <h1 class="text-2xl font-semibold text-gray-900 dark:text-gray-100">{{ $ticket->title }}</h1>
                    <span class="text-xl text-gray-400 dark:text-gray-500 font-light">
                        #{{ str_pad($ticket->id, 4, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <div class="flex items-center gap-2 mt-3">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-semibold {{ badge_color($ticket->status->color) }}">
                        <svg class="w-2.5 h-2.5 fill-current" viewBox="0 0 8 8"><circle cx="4" cy="4" r="4"/></svg>
                        {{ $ticket->status->label ?? $ticket->status->name }}
                    </span>
                    <span class="inline-flex items-center px-2.5 py-1 rounded-full text-xs font-medium {{ badge_color($ticket->category->color) }}">
                        {{ $ticket->category->label ?? $ticket->category->name }}
                    </span>
                </div>
            </div>

            {{-- Thread --}}
            <div class="relative">
                {{-- connecting line --}}
                <div class="absolute left-5 top-5 bottom-5 w-0.5 bg-gray-200 dark:bg-gray-700"></div>

                <div class="space-y-4">

                    {{-- Original ticket, styled as first "comment" --}}
                    <div class="relative flex gap-4">
                        <div class="relative z-10 flex-shrink-0 w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                            <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.4c-3.3 0-9.8 1.6-9.8 4.9v2.5h19.6v-2.5c0-3.3-6.5-4.9-9.8-4.9z"/>
                            </svg>
                        </div>
                        <div class="flex-1 min-w-0 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                            <div class="flex items-center justify-between px-4 py-2 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                                <div class="text-sm text-gray-600 dark:text-gray-300">
                                    <span class="font-semibold text-gray-900 dark:text-gray-100">
                                        {{ $ticket->creator->displayName() ?? $ticket->creator->matricule }}
                                    </span>
                                    a créé ce ticket
                                    <span class="text-gray-400 dark:text-gray-500">&middot; {{ $ticket->created_at->diffForHumans() }}</span>
                                </div>
                            </div>
                            <div class="px-4 py-4">
                                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $ticket->content }}</p>

                                @if ($ticket->misc)
                                    @php $ext = strtolower(pathinfo($ticket->misc, PATHINFO_EXTENSION)); @endphp
                                    <div class="mt-3">
                                        @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                            <a href="{{ asset('storage/' . $ticket->misc) }}" target="_blank">
                                                <img src="{{ asset('storage/' . $ticket->misc) }}" alt="Pièce jointe"
                                                    class="max-h-40 rounded-md border border-gray-200 dark:border-gray-700 hover:opacity-90 transition">
                                            </a>
                                        @else
                                            <a href="{{ asset('storage/' . $ticket->misc) }}" target="_blank"
                                            class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                </svg>
                                                {{ strtoupper($ext) }}
                                            </a>
                                        @endif
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    {{-- Replies --}}
                    @foreach ($ticket->replies as $reply)
                        @php $badge = $roleBadges[$reply->user->role?->name] ?? null; @endphp
                        <div class="relative flex gap-4">
                            <div class="relative z-10 flex-shrink-0 w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                                <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                                    <path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.4c-3.3 0-9.8 1.6-9.8 4.9v2.5h19.6v-2.5c0-3.3-6.5-4.9-9.8-4.9z"/>
                                </svg>
                            </div>
                            <div class="flex-1 min-w-0 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 overflow-hidden">
                                <div class="flex items-center justify-between px-4 py-2 bg-gray-50 dark:bg-gray-900/50 border-b border-gray-200 dark:border-gray-700">
                                    <div class="flex items-center gap-2 text-sm text-gray-600 dark:text-gray-300">
                                        <span class="font-semibold text-gray-900 dark:text-gray-100">
                                            {{ $reply->user->displayName() ?? $reply->user->matricule }}
                                        </span>
                                        @if ($badge)
                                            <span class="px-2 py-0.5 rounded-full text-xs font-medium {{ $badge['class'] }}">
                                                {{ $badge['label'] }}
                                            </span>
                                        @endif
                                        a répondu
                                        <span class="text-gray-400 dark:text-gray-500">&middot; {{ $reply->created_at->diffForHumans() }}</span>
                                    </div>
                                </div>
                                <div class="px-4 py-4">
                                    <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line">{{ $reply->content }}</p>

                                    @if ($reply->misc)
                                        @php $ext = strtolower(pathinfo($reply->misc, PATHINFO_EXTENSION)); @endphp
                                        <div class="mt-3">
                                            @if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp']))
                                                <a href="{{ asset('storage/' . $reply->misc) }}" target="_blank">
                                                    <img src="{{ asset('storage/' . $reply->misc) }}" alt="Pièce jointe"
                                                        class="max-h-40 rounded-md border border-gray-200 dark:border-gray-700 hover:opacity-90 transition">
                                                </a>
                                            @else
                                                <a href="{{ asset('storage/' . $reply->misc) }}" target="_blank"
                                                class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 dark:text-gray-300 border border-gray-200 dark:border-gray-700 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                            d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                                    </svg>
                                                    {{ strtoupper($ext) }}
                                                </a>
                                            @endif
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach

                </div>
            </div>

            {{-- Reply form --}}
            <div class="relative flex gap-4 mt-6">
                <div class="flex-shrink-0 w-10 h-10 rounded-full bg-gray-200 dark:bg-gray-700 flex items-center justify-center">
                    <svg class="w-5 h-5 text-gray-500 dark:text-gray-400" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M12 12c2.7 0 4.9-2.2 4.9-4.9S14.7 2.2 12 2.2 7.1 4.4 7.1 7.1 9.3 12 12 12zm0 2.4c-3.3 0-9.8 1.6-9.8 4.9v2.5h19.6v-2.5c0-3.3-6.5-4.9-9.8-4.9z"/>
                    </svg>
                </div>
                <div class="flex-1 bg-white dark:bg-gray-800 rounded-lg border border-gray-200 dark:border-gray-700 p-4">
                   <form method="POST" action="{{ route('tickets.reply', $ticket) }}" enctype="multipart/form-data"
                        x-data="{ fileName: null, previewUrl: null }">
                        @csrf
                        <textarea name="content" rows="3" placeholder="Laisser un commentaire"
                            class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md"></textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />

                        <div class="flex items-center justify-between mt-3">
                            <div class="flex items-center gap-3">
                                <label for="misc" class="inline-flex items-center gap-2 px-3 py-1.5 text-sm text-gray-600 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.172 7l-6.586 6.586a2 2 0 102.828 2.828l6.414-6.414a4 4 0 10-5.656-5.656l-6.415 6.585a6 6 0 108.486 8.486L20.5 13" />
                                    </svg>
                                    <span x-text="fileName ?? 'Joindre un fichier'"></span>
                                </label>
                                <input type="file" name="misc" id="misc" class="hidden" x-ref="miscInput"
                                    @change="
                                        const file = $event.target.files[0];
                                        fileName = file?.name ?? null;
                                        previewUrl = (file && file.type.startsWith('image/')) ? URL.createObjectURL(file) : null;
                                    ">

                                <template x-if="previewUrl">
                                    <div class="relative">
                                        <img :src="previewUrl" class="w-10 h-10 object-cover rounded-md border border-gray-300 dark:border-gray-600">
                                        <button type="button"
                                            @click="fileName = null; previewUrl = null; $refs.miscInput.value = '';"
                                            class="absolute -top-1.5 -right-1.5 w-4 h-4 flex items-center justify-center bg-gray-700 text-white rounded-full text-[10px] leading-none">
                                            &times;
                                        </button>
                                    </div>
                                </template>
                            </div>

                            <x-primary-button>Répondre</x-primary-button>
                        </div>

                        <x-input-error :messages="$errors->get('misc')" class="mt-2" />
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>