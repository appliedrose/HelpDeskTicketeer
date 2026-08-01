<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Tickets</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg p-6">

                <h1 class="text-lg font-medium text-gray-900 dark:text-gray-100 mb-4">Créer un tiquet</h1>

                <form method="POST" action="{{ route('tickets.store') }}" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div>
                        <x-input-label for="title" value="Titre" />
                        <x-text-input id="title" name="title" type="text" class="mt-1 block w-full" value="{{ old('title') }}" />
                        <x-input-error :messages="$errors->get('title')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="category_id" value="Categorie" />
                        <select name="category_id" id="category_id"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                            @foreach ($categories as $category)
                                <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>
                                    {{ $category->label }}
                                </option>
                            @endforeach
                        </select>
                        <x-input-error :messages="$errors->get('category_id')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="content" value="Contenu" />
                        <textarea name="content" id="content" rows="5"
                            class="mt-1 block w-full border-gray-300 dark:border-gray-700 dark:bg-gray-900 dark:text-gray-300 rounded-md shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('content') }}</textarea>
                        <x-input-error :messages="$errors->get('content')" class="mt-2" />
                    </div>

                    <div>
                        <x-input-label for="email" value="[Facultatif] E-Mail" />
                        <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" 
                            value="{{ old('email', auth()->user()?->email) }}" />
                        <x-input-error :messages="$errors->get('email')" class="mt-2" />
                    </div>

                    <div>
                        <div x-data="{ fileName: null, previewUrl: null }">
                            <x-input-label for="misc" value="[Facultatif] Details supplémentaires:" />

                            <div class="mt-1 flex items-center gap-3">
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

                            <x-input-error :messages="$errors->get('misc')" class="mt-2" />
                        </div>
                    </div>

                    <div class="flex justify-end">
                        <x-primary-button>Save</x-primary-button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>