@props(['clientPages' => true, 'exports' => true, 'columns' => true])

<div x-data="tableControls" data-page-size="{{ $clientPages ? 10 : 0 }}" class="min-w-0 space-y-4">
    <div x-cloak class="flex flex-wrap items-center justify-between gap-3">
        <div class="w-full sm:max-w-sm">
            <label class="relative block">
                <span class="sr-only">Rechercher dans le tableau</span>
                <x-ui.icon name="search" class="pointer-events-none absolute inset-y-0 left-3 my-auto size-4 text-muted" />
                <input type="search" class="ui-input pl-9" x-model="query" x-on:input="page = 1"
                    placeholder="Rechercher dans le tableau">
            </label>
        </div>
        @if ($exports || $columns)
            <div class="flex flex-wrap items-center gap-2">
                @if ($columns)
                    <details class="relative" x-on:click.outside="$el.open = false">
                        <summary class="ui-button ui-button-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden">Colonnes
                            <x-ui.icon name="chevron" class="size-4" />
                        </summary>
                        <div class="absolute left-0 z-20 mt-2 max-h-56 min-w-40 overflow-y-auto rounded-xl border border-line bg-white p-2 shadow-lg sm:right-0 sm:left-auto">
                            <template x-for="(column, index) in columns" :key="index">
                                <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm hover:bg-slate-50">
                                    <input type="checkbox" x-model="column.visible" :disabled="column.visible && visibleColumns === 1">
                                    <span x-text="column.label"></span>
                                </label>
                            </template>
                        </div>
                    </details>
                @endif
                @if ($exports)
                    <details class="relative" x-on:click.outside="$el.open = false">
                        <summary class="ui-button ui-button-secondary cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                            <x-ui.icon name="download" class="size-4" />
                            Exporter
                        </summary>
                        <div class="absolute left-0 z-20 mt-2 min-w-40 space-y-1 rounded-xl border border-line bg-white p-1.5 shadow-lg sm:right-0 sm:left-auto">
                            <button type="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50" x-on:click="exportTable('copy')">Copier</button>
                            <button type="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50" x-on:click="exportTable('csv')">CSV</button>
                            <button type="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50" x-on:click="exportTable('xlsx')">Excel</button>
                            <button type="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50" x-on:click="exportTable('print')">Imprimer / PDF</button>
                        </div>
                    </details>
                @endif
            </div>
        @endif
    </div>

    <div x-ref="tableWrap" class="ui-table-scroll rounded-xl border border-line">
        {{ $slot }}
    </div>
    <div x-cloak class="flex flex-wrap items-center justify-between gap-2 text-sm text-muted">
        <span role="status" x-text="summary"></span>
        @if ($clientPages)
            <nav x-show="lastPage > 1" aria-label="Pagination du tableau" class="flex items-center gap-2">
                <button type="button" class="ui-button ui-button-secondary ui-button-small" x-on:click="page--" :disabled="page === 1">Précédent</button>
                <span x-text="page + ' / ' + lastPage" class="tabular-nums"></span>
                <button type="button" class="ui-button ui-button-secondary ui-button-small" x-on:click="page++" :disabled="page >= lastPage">Suivant</button>
            </nav>
        @endif
    </div>
    <p role="status" x-cloak x-show="feedback" x-text="feedback" class="text-sm text-slate-700"></p>
</div>
