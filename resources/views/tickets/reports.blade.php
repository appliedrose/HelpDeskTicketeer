<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Rapports</h2>
    </x-slot>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.8/css/jquery.dataTables.min.css">
    <script src="https://cdn.datatables.net/1.13.8/js/jquery.dataTables.min.js"></script>
    <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/dataTables.buttons.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.html5.min.js"></script>
    <script src="https://cdn.datatables.net/buttons/2.4.2/js/buttons.print.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.10.1/jszip.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/pdfmake.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.2.7/vfs_fonts.js"></script>

    @php
        // Drop your logo file at public/images/logo.png (or adjust the path below).
        // Leave it missing and the PDF simply skips the logo block.
        $reportLogoPath = public_path('images/logo.png');
        $reportLogoBase64 = file_exists($reportLogoPath)
            ? 'data:image/png;base64,' . base64_encode(file_get_contents($reportLogoPath))
            : null;
    @endphp

    <style>
        @media (prefers-color-scheme: dark) {
            table.dataTable, table.dataTable thead th, table.dataTable tbody td {
                color: #d1d5db;
                border-color: #374151 !important;
            }
            table.dataTable tbody tr { background-color: #1f2937 !important; }
            table.dataTable.stripe tbody tr.odd, table.dataTable.display tbody tr.odd {
                background-color: #1a2231 !important;
            }
            table.dataTable tbody tr:hover { background-color: #273449 !important; }
            .dataTables_wrapper .dataTables_filter input,
            .dataTables_wrapper .dataTables_length select {
                background-color: #111827;
                border-color: #374151;
                color: #d1d5db;
            }
            .dataTables_wrapper .dataTables_info,
            .dataTables_wrapper .dataTables_filter label,
            .dataTables_wrapper .dataTables_length label {
                color: #9ca3af;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button {
                color: #d1d5db !important;
                border-color: #374151;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button.current {
                background: #4f46e5 !important;
                border-color: #4f46e5 !important;
                color: #fff !important;
            }
            .dataTables_wrapper .dataTables_paginate .paginate_button:hover {
                background: #374151 !important;
                border-color: #374151 !important;
                color: #fff !important;
            }
            .dt-buttons .dt-button {
                background-color: #374151 !important;
                border-color: #4b5563 !important;
                color: #f3f4f6 !important;
            }
            .dt-buttons .dt-button:hover {
                background-color: #4b5563 !important;
            }
        }
    </style>

    <div class="py-12"
         x-data="{
            period: 'all',
            statusFilter: '',
            categoryFilter: '',
            subView: 'tickets',
            loading: true,
            ticketsTable: null,
            staffTable: null,
            summary: null,

            async load() {
                this.loading = true;
                try {
                    const params = new URLSearchParams({ period: this.period });
                    if (this.statusFilter) params.set('status_filter', this.statusFilter);
                    if (this.categoryFilter) params.set('category_filter', this.categoryFilter);

                    const res = await fetch('{{ route('tickets.reports.data') }}?' + params.toString());
                    if (!res.ok) {
                        console.error('Reports request failed:', res.status, await res.text());
                        this.loading = false;
                        return;
                    }
                    const report = await res.json();
                    this.summary = report.summary;
                    this.$nextTick(() => this.renderTables(report));
                } catch (err) {
                    console.error('Reports load error:', err);
                }
                this.loading = false;
            },

            periodLabelText() {
                const map = { all: 'Tout le temps', month: 'Ce mois', week: 'Cette semaine' };
                return map[this.period] || this.period;
            },

            // Shared PDF header/footer builder used by both export buttons.
            // Edit COMPANY_NAME below to customize the branding.
            pdfCustomize(doc, title, extraRow) {
                const COMPANY_NAME = 'CPG - Equipe HelpDesk'; // <-- EDIT ME
                const LOGO_BASE64 = {{ Illuminate\Support\Js::from($reportLogoBase64) }};
                const generatedBy = '{{ auth()->user()->displayName() ?? auth()->user()->matricule }}';
                const now = new Date();
                const generatedAt = now.toLocaleDateString('fr-FR') + ' à ' + now.toLocaleTimeString('fr-FR');

                doc.pageMargins = [30, 45, 30, 40];
                doc.defaultStyle.fontSize = 9;

                const headerBlocks = [];
                if (LOGO_BASE64) {
                    headerBlocks.push({ image: LOGO_BASE64, width: 200, margin: [0, 0, 0, 8] });
                }
                headerBlocks.push(
                    { text: COMPANY_NAME, style: 'companyName', margin: [0, 0, 0, 2] },
                    { text: title, style: 'reportTitle', margin: [0, 0, 0, 4] },
                    { text: 'Créé par ' + generatedBy + ' le ' + generatedAt, style: 'metaText', margin: [0, 0, 0, 12] },
                );
                if (extraRow) headerBlocks.push(extraRow);

                doc.content.unshift(...headerBlocks);

                // Center the exported table by forcing equal-width columns
                // instead of DataTables' default content-based sizing.
                const tableBlock = doc.content.find(c => c.table);
                if (tableBlock) {
                    const colCount = tableBlock.table.body[0].length;
                    tableBlock.table.widths = Array(colCount).fill('*');
                }

                doc.styles.companyName = { fontSize: 14, bold: true, color: '#4f46e5' };
                doc.styles.reportTitle = { fontSize: 12, bold: true };
                doc.styles.metaText = { fontSize: 8, color: '#666666' };
                doc.styles.summaryText = { fontSize: 9, bold: true };
                doc.styles.tableHeader.fillColor = '#4f46e5';
                doc.styles.tableHeader.color = '#ffffff';

                doc.footer = (currentPage, pageCount) => ({
                    text: 'Page ' + currentPage + ' / ' + pageCount,
                    alignment: 'center', fontSize: 8, margin: [0, 10, 0, 0]
                });
            },

            renderTables(report) {
                if (this.ticketsTable) { this.ticketsTable.destroy(); $('#ticketsTable tbody').empty(); this.ticketsTable = null; }
                if (this.staffTable) { this.staffTable.destroy(); $('#staffTable tbody').empty(); this.staffTable = null; }

                const frLang = {
                    search: 'Rechercher:',
                    lengthMenu: 'Afficher _MENU_',
                    info: '_START_ à _END_ sur _TOTAL_',
                    infoEmpty: 'Aucune entrée',
                    zeroRecords: 'Aucun résultat trouvé',
                    paginate: { previous: 'Préc.', next: 'Suiv.' }
                };

                this.ticketsTable = $('#ticketsTable').DataTable({
                    data: report.tickets,
                    columns: [
                        { data: 'title', title: 'Titre' },
                        { data: 'status', title: 'Statut' },
                        { data: 'category', title: 'Catégorie' },
                        { data: 'creator', title: 'Créé par' },
                        { data: 'handler', title: 'Pris en charge par' },
                        { data: 'created_at', title: 'Date' },
                    ],
                    pageLength: 10,
                    language: frLang,
                    dom: 'Bfrtip',
                    buttons: [
                        { extend: 'csv', text: 'Exporter CSV', filename: 'tickets_' + this.period },
                        { extend: 'excel', text: 'Exporter Excel', filename: 'tickets_' + this.period },
                        { extend: 'pdf', text: 'Exporter PDF', title: '', filename: 'tickets_' + this.period, orientation: 'landscape',
                          customize: (doc) => {
                              const totalRow = { text: 'Nombre de tickets: ' + report.tickets.length, style: 'summaryText', margin: [0, 0, 0, 12] };
                              this.pdfCustomize(doc, 'Rapport d\'activité — Tickets — ' + this.periodLabelText(), totalRow);
                          } },
                    ]
                });

                this.staffTable = $('#staffTable').DataTable({
                    data: report.staff,
                    columns: [
                        { data: 'name', title: 'Nom', defaultContent: '—' },
                        { data: 'matricule', title: 'Matricule' },
                        { data: 'total', title: 'Tickets pris en charge' },
                        { data: 'resolved', title: 'Résolus' },
                        { data: 'pending', title: 'En attente' },
                        { data: 'last_activity', title: 'Dernière activité' },
                    ],
                    pageLength: 10,
                    language: frLang,
                    dom: 'Bfrtip',
                    buttons: [
                        { extend: 'csv', text: 'Exporter CSV', filename: 'membres_' + this.period },
                        { extend: 'excel', text: 'Exporter Excel', filename: 'membres_' + this.period },
                        { extend: 'pdf', text: 'Exporter PDF', title: '', filename: 'membres_' + this.period,
                          customize: (doc) => {
                              const summaryRow = {
                                  columns: [
                                      { text: 'Total pris en charge: ' + (this.summary?.total ?? '—'), style: 'summaryText' },
                                      { text: 'Taux de résolution: ' + (this.summary?.resolution_rate ?? 0) + '%', style: 'summaryText' },
                                      { text: 'En attente: ' + (this.summary?.pending ?? '—'), style: 'summaryText' },
                                      { text: 'Dernière activité: ' + (this.summary?.last_activity ?? '—'), style: 'summaryText' },
                                  ],
                                  margin: [0, 0, 0, 16]
                              };
                              this.pdfCustomize(doc, 'Rapport d\'activité — Membres — ' + this.periodLabelText(), summaryRow);
                          } },
                    ]
                });
            }
         }"
         x-init="load()">

        <div class="max-w-6xl mx-auto sm:px-6 lg:px-8 space-y-6">

            {{-- Filters --}}
            <div class="flex flex-wrap items-center gap-3">
                <div class="inline-flex rounded-full bg-gray-100 dark:bg-gray-700 divide-x divide-gray-300 dark:divide-gray-600 overflow-hidden">
                    <template x-for="[key, label] in [['all', 'Tout'], ['month', 'Ce mois'], ['week', 'Cette semaine']]" :key="key">
                        <button type="button" @click="period = key; load()"
                            :class="period === key ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300 hover:bg-gray-200 dark:hover:bg-gray-600'"
                            class="px-4 py-1.5 text-xs font-semibold transition" x-text="label"></button>
                    </template>
                </div>

                <select x-model="statusFilter" @change="load()"
                    class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md">
                    <option value="">Tous les statuts</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status->name }}">{{ $status->label ?? $status->name }}</option>
                    @endforeach
                </select>

                <select x-model="categoryFilter" @change="load()"
                    class="text-sm border-gray-300 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 rounded-md">
                    <option value="">Toutes les catégories</option>
                    @foreach ($categories as $category)
                        <option value="{{ $category->name }}">{{ $category->label ?? $category->name }}</option>
                    @endforeach
                </select>

                <div class="inline-flex rounded-full bg-gray-100 dark:bg-gray-700 divide-x divide-gray-300 dark:divide-gray-600 overflow-hidden ml-auto">
                    <button type="button" @click="subView = 'tickets'"
                        :class="subView === 'tickets' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300'"
                        class="px-4 py-1.5 text-xs font-semibold transition">
                        Tickets
                    </button>
                    <button type="button" @click="subView = 'staff'"
                        :class="subView === 'staff' ? 'bg-indigo-600 text-white' : 'text-gray-600 dark:text-gray-300'"
                        class="px-4 py-1.5 text-xs font-semibold transition">
                        Membres
                    </button>
                </div>
            </div>

            {{-- Tables --}}
            <div x-show="subView === 'tickets'" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 overflow-x-auto">
                <table id="ticketsTable" class="display w-full"></table>
            </div>

            <div x-show="subView === 'staff'" class="space-y-4">

                {{-- Team summary cards --}}
                <div x-show="summary" class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Total pris en charge</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100" x-text="summary?.total"></p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Taux de résolution</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100" x-text="(summary?.resolution_rate ?? 0) + '%'"></p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                        <p class="text-xs text-gray-500 dark:text-gray-400">En attente (équipe)</p>
                        <p class="text-2xl font-semibold text-gray-900 dark:text-gray-100" x-text="summary?.pending"></p>
                    </div>
                    <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-5">
                        <p class="text-xs text-gray-500 dark:text-gray-400">Dernière activité (équipe)</p>
                        <p class="text-lg font-semibold text-gray-900 dark:text-gray-100" x-text="summary?.last_activity"></p>
                    </div>
                </div>

                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 overflow-x-auto">
                    <table id="staffTable" class="display w-full"></table>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>