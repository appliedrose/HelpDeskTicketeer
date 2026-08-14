<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">{{ auth()->user()->isAdmin() ? "Vue globale — toute l'équipe" : 'Vue personnelle — vos tickets uniquement' }}</h2>
    </x-slot>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4"></script>

    <div class="py-12"
         x-data="{
            period: 'all',
            view: 'overview',
            statusFilter: '',
            categoryFilter: '',
            staffId: '',
            staffSearch: '',
            staffMembers: {{ Js::from($staffMembers) }},
            loading: true,
            statusChart: null,
            categoryChart: null,
            staffChart: null,
            data: null,
            isAdmin: {{ auth()->user()->isAdmin() ? 'true' : 'false' }},

            get filteredStaff() {
                if (!this.staffSearch) return this.staffMembers;
                const q = this.staffSearch.toLowerCase();
                return this.staffMembers.filter(s =>
                    (s.name ?? '').toLowerCase().includes(q) || (s.matricule ?? '').toLowerCase().includes(q)
                );
            },
            switchView(v) {
                this.view = v;
                this.statusFilter = '';
                this.categoryFilter = '';
                if (v !== 'staff') {
                    this.staffId = '';
                    this.staffSearch = '';
                    this.load();
                }
            },

            selectStaff(s) {
                this.staffId = s.id;
                this.staffSearch = s.name ?? s.matricule;
                this.load();
            },

            async load() {
                this.loading = true;
                try {
                    const params = new URLSearchParams({ period: this.period });
                    if (this.view === 'status' && this.statusFilter) params.set('status_filter', this.statusFilter);
                    if (this.view === 'category' && this.categoryFilter) params.set('category_filter', this.categoryFilter);
                    if (this.view === 'staff' && this.staffId) params.set('staff_id', this.staffId);

                    const res = await fetch('{{ route('tickets.dashboard.stats') }}?' + params.toString());
                    if (!res.ok) {
                        console.error('Stats request failed:', res.status, await res.text());
                        this.loading = false;
                        return;
                    }
                    this.data = await res.json();
                    this.$nextTick(() => this.renderCharts());
                } catch (err) {
                    console.error('Dashboard load error:', err);
                }
                this.loading = false;
            },

            renderCharts() {
                ['statusChart', 'categoryChart', 'staffChart'].forEach(id => {
                    const existing = Chart.getChart(id);
                    if (existing) existing.destroy();
                });
                this.statusChart = null;
                this.categoryChart = null;
                this.staffChart = null;

                const showStatus = this.view !== 'status';
                const showCategory = this.view !== 'category';
                const showStaff = this.isAdmin && !!this.data.by_staff;

                if (showStatus) {
                    const ctx = document.getElementById('statusChart');
                    if (ctx) {
                        this.statusChart = new Chart(ctx, {
                            type: 'doughnut',
                            data: {
                                labels: this.data.by_status.map(s => s.label ?? s.name),
                                datasets: [{
                                    data: this.data.by_status.map(s => s.total),
                                    backgroundColor: this.data.by_status.map(s => window.badgeHex(s.color)),
                                }]
                            },
                            options: { maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } } }
                        });
                    }
                }

                if (showCategory) {
                    const ctx = document.getElementById('categoryChart');
                    if (ctx) {
                        this.categoryChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: this.data.by_category.map(c => c.label ?? c.name),
                                datasets: [{
                                    label: 'Tickets',
                                    data: this.data.by_category.map(c => c.total),
                                    backgroundColor: this.data.by_category.map(c => window.badgeHex(c.color)),
                                }]
                            },
                            options: { maintainAspectRatio: false, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
                        });
                    }
                }

                if (showStaff) {
                    const ctx = document.getElementById('staffChart');
                    if (ctx) {
                        this.staffChart = new Chart(ctx, {
                            type: 'bar',
                            data: {
                                labels: this.data.by_staff.map(s => s.name ?? s.matricule),
                                datasets: [{
                                    label: 'Tickets pris en charge',
                                    data: this.data.by_staff.map(s => s.total),
                                    backgroundColor: '#6366f1',
                                }]
                            },
                            options: {
                                indexAxis: 'y',
                                maintainAspectRatio: false,
                                plugins: { legend: { display: false } },
                                scales: { x: { beginAtZero: true, ticks: { stepSize: 1 } } }
                            }
                        });
                    }
                }
            }
         }"
         x-init="load()">

        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">
            {{-- Period tabs --}}
            <div class="inline-flex rounded-full bg-gray-100 dark:bg-gray-700 divide-x divide-gray-300 dark:divide-gray-600 overflow-hidden">
                <template x-for="[key, label] in [['all', 'Tout'], ['month', 'Ce mois'], ['week', 'Cette semaine']]" :key="key">
                    <button type="button" @click="period = key; load()"
                        :class="period === key ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                        class="px-4 py-1.5 text-xs font-semibold transition" x-text="label"></button>
                </template>
            </div>

            {{-- View tabs (role-aware) --}}
            <div class="inline-flex rounded-full bg-gray-100 dark:bg-gray-700 divide-x divide-gray-300 dark:divide-gray-600 overflow-hidden">
                <button type="button" @click="switchView('overview')"
                    :class="view === 'overview' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                    class="px-4 py-1.5 text-xs font-semibold transition"
                    x-text="isAdmin ? 'Global' : 'Personnel'"></button>

                <button type="button" @click="switchView('status')"
                    :class="view === 'status' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                    class="px-4 py-1.5 text-xs font-semibold transition">
                    Par statut
                </button>

                <button type="button" @click="switchView('category')"
                    :class="view === 'category' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                    class="px-4 py-1.5 text-xs font-semibold transition">
                    Par catégorie
                </button>

                <button type="button" x-show="isAdmin" @click="switchView('staff')"
                    :class="view === 'staff' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                    class="px-4 py-1.5 text-xs font-semibold transition">
                    Par membre
                </button>
            </div>

            {{-- Status filter select (only on status tab) --}}
            <div x-show="view === 'status'" class="max-w-xs">
                <select x-model="statusFilter" @change="load()"
                    class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md">
                    <option value="">Choisir un statut...</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->name }}">{{ $status->label ?? $status->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Category filter select (only on category tab) --}}
            <div x-show="view === 'category'" class="max-w-xs">
                <select x-model="categoryFilter" @change="load()"
                    class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md">
                    <option value="">Choisir une catégorie...</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->label ?? $category->name }}</option>
                    @endforeach
                </select>
            </div>

            {{-- Staff search (only on staff tab) --}}
            <div x-show="view === 'staff'" class="relative max-w-xs" x-data="{ open: false }" @click.outside="open = false">
                <input type="text" x-model="staffSearch" @focus="open = true" @input="open = true"
                    placeholder="Rechercher par nom ou matricule..."
                    class="w-full text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md">
                <div x-show="open" x-cloak
                     class="absolute z-20 mt-1 w-full max-h-48 overflow-y-auto bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow-lg">
                    <template x-for="s in filteredStaff" :key="s.id">
                        <button type="button" @click="selectStaff(s); open = false"
                            class="block w-full text-left px-3 py-2 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-100 dark:hover:bg-gray-700">
                            <span x-text="(s.name ?? s.matricule) + ' — ' + s.matricule"></span>
                        </button>
                    </template>
                    <div x-show="filteredStaff.length === 0" class="px-3 py-2 text-sm text-gray-400">Aucun résultat</div>
                </div>
            </div>

            {{-- Summary cards --}}
            <div x-show="data && !(view === 'staff' && !staffId)" class="grid grid-cols-2 sm:grid-cols-3 gap-4">
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Total</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100" x-text="data?.total"></p>
                </div>
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                    <p class="text-xs text-gray-500 dark:text-gray-400">Non assignés</p>
                    <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100" x-text="data?.unassigned"></p>
                </div>
            </div>

            {{-- Charts grid: status, category, staff all in one row, each hiding on its own matching tab --}}
            <div x-show="!(view === 'staff' && !staffId)" class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
                <div x-show="view !== 'status'" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Par statut</h3>
                    <div style="height: 220px;">
                        <canvas id="statusChart"></canvas>
                    </div>
                </div>
                <div x-show="view !== 'category'" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Par catégorie</h3>
                    <div style="height: 220px;">
                        <canvas id="categoryChart"></canvas>
                    </div>
                </div>
                <div x-show="isAdmin && view !== 'staff' && data?.by_staff" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-6">
                    <h3 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Par membre</h3>
                    <div style="height: 220px;">
                        <canvas id="staffChart"></canvas>
                    </div>
                </div>
            </div>

            <p x-show="view === 'staff' && !staffId" class="text-sm text-gray-500 dark:text-gray-400">
                Recherchez un membre pour voir ses statistiques personnelles.
            </p>

        </div>
    </div>

    <script>
        window.badgeHex = function (key) {
            const map = {
                green: '#22c55e', blue: '#3b82f6', teal: '#14b8a6', red: '#ef4444',
                orange: '#f97316', gray: '#9ca3af', indigo: '#6366f1', purple: '#a855f7',
                cyan: '#06b6d4', yellow: '#eab308', pink: '#ec4899', slate: '#64748b',
            };
            return map[key] ?? '#9ca3af';
        };
    </script>
</x-app-layout>