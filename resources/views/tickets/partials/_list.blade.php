@forelse ($tickets as $ticket)
    <div class="bg-white dark:bg-gray-800 shadow-sm rounded-lg p-6">
        <div class="flex justify-between items-start">
            <div>
                <h3 class="text-base font-semibold text-gray-900 dark:text-gray-100">
                    <a href="{{ route('tickets.show', $ticket) }}" class="underline hover:text-indigo-600 dark:hover:text-indigo-400">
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
                    @if ($ticket->handled_by)
                        <span class="mx-1">&middot;</span>
                        <span class="{{ $ticket->handled_by === auth()->id() ? 'text-gray-500 dark:text-gray-400' : 'text-red-600 dark:text-red-400 font-medium' }}">
                            Pris en charge par {{ $ticket->handler->displayName() ?? $ticket->handler->matricule }}
                        </span>
                    @endif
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

            @if ($authUser->isAdmin() && $ticket->handled_by === $authUser->id)
                {{-- admin currently handling: status control + release --}}
                <form method="POST" action="{{ route('tickets.markStatus', $ticket) }}" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status_id" onchange="this.form.submit()"
                        class="text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected($ticket->status_id === $status->id)>
                                {{ $status->label ?? $status->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <form method="POST" action="{{ route('tickets.release', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                        Relâcher
                    </button>
                </form>

            @elseif ($authUser->isAdmin())
                {{-- admin, unassigned OR assigned to someone else: can always claim/override --}}
                <form method="POST" action="{{ route('tickets.takeCharge', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                        Prendre en charge
                    </button>
                </form>

                <form method="POST" action="{{ route('tickets.cancel', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700 rounded-md hover:bg-red-50 dark:hover:bg-red-900/30">
                        Annuler
                    </button>
                </form>

            @elseif ($authUser->isStaff() && $ticket->handled_by === $authUser->id)
                {{-- staff currently handling: status control + release --}}
                <form method="POST" action="{{ route('tickets.markStatus', $ticket) }}" class="flex items-center gap-2">
                    @csrf
                    @method('PATCH')
                    <select name="status_id" onchange="this.form.submit()"
                        class="text-xs border-gray-300 dark:border-gray-600 dark:bg-gray-900 dark:text-gray-300 rounded-md">
                        @foreach ($statuses as $status)
                            <option value="{{ $status->id }}" @selected($ticket->status_id === $status->id)>
                                {{ $status->label ?? $status->name }}
                            </option>
                        @endforeach
                    </select>
                </form>

                <form method="POST" action="{{ route('tickets.release', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold text-gray-700 dark:text-gray-300 border border-gray-300 dark:border-gray-600 rounded-md hover:bg-gray-50 dark:hover:bg-gray-700">
                        Relâcher
                    </button>
                </form>

            @elseif ($authUser->isStaff() && ! $ticket->handled_by)
                {{-- staff, unassigned: can claim --}}
                <form method="POST" action="{{ route('tickets.takeCharge', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                        Prendre en charge
                    </button>
                </form>

                <form method="POST" action="{{ route('tickets.cancel', $ticket) }}">
                    @csrf
                    @method('PATCH')
                    <button type="submit"
                        class="px-3 py-1.5 text-xs font-semibold text-red-700 dark:text-red-300 border border-red-300 dark:border-red-700 rounded-md hover:bg-red-50 dark:hover:bg-red-900/30">
                        Annuler
                    </button>
                </form>

            {{-- staff, assigned to someone else: no actions, just the "Pris en charge par" text above --}}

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

            <a href="{{ route('tickets.show', $ticket) }}"
               class="px-3 py-1.5 text-xs font-semibold text-white bg-indigo-600 rounded-md hover:bg-indigo-700">
                Voir
            </a>
        </div>
    </div>
@empty
    <p class="text-gray-500 dark:text-gray-400">Aucun ticket pour le moment.</p>
@endforelse