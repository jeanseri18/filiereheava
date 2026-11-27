@extends('layouts.app')
@section('title', 'Dossiers et fichiers')

@section('content')
    @php
        $tabs = [
            'documents.index' => 'Tous',
            'documents.sharedWithMe' => 'Partagés avec moi',
            'documents.sharedByMe' => 'Partagés par moi',
            'documents.unclassified' => 'À classer',
        ];
        $currentTab = request()->route()?->getName();
        $query = array_filter(['search' => $search, 'labels' => $filters]);
    @endphp

    <div class="ui-page" x-data="documentFilters(@js($labelOptions), @js($filters), @js($labelCounts), @js($totals))">
        <x-ui.page-heading title="Dossiers et fichiers">
            <x-slot:actions>
                <a class="ui-button ui-button-secondary" href="{{ route('documents.files.create') }}">
                    <x-ui.icon name="file" class="size-4" /> Ajouter un fichier
                </a>
                <a class="ui-button ui-button-primary" href="{{ route('documents.create') }}">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un dossier
                </a>
            </x-slot:actions>
        </x-ui.page-heading>

        <x-ui.feedback />

        <section class="ui-card">
            <div x-ref="tabs">
                <nav aria-label="Dossiers et fichiers" class="flex flex-wrap gap-2 border-b border-line px-4 py-3 sm:px-5">
                    @foreach ([['documents.index', 'folder', 'Dossiers', ! $files], ['documents.files.index', 'file', 'Fichiers', $files]] as [$route, $icon, $title, $selected])
                        <a href="{{ route($route, $query) }}"
                            @if ($selected) aria-current="page" @endif
                            @class([
                                'ui-button',
                                'bg-brand-700 text-white hover:bg-brand-800' => $selected,
                                'ui-button-secondary' => ! $selected,
                            ])>
                            <x-ui.icon :name="$icon" class="size-4" /> {{ $title }}
                            <span @class([
                                'rounded-md px-1.5 py-0.5 text-xs font-semibold tabular-nums',
                                'bg-white/20 text-white' => $selected,
                                'bg-slate-100 text-ink' => ! $selected,
                            ]) x-text="totals[@js($route)]">{{ $totals[$route] }}</span>
                        </a>
                    @endforeach
                </nav>
                @unless ($files)
                    <nav aria-label="Vues des dossiers" class="flex flex-wrap gap-1 border-b border-line bg-canvas/60 px-3 py-2.5 sm:px-4">
                        @foreach ($tabs as $route => $label)
                            <a href="{{ route($route, $query) }}"
                                @if ($currentTab === $route) aria-current="page" @endif
                                @class([
                                    'rounded-lg px-3 py-2 text-sm font-medium',
                                    'bg-brand-700 font-semibold text-white' => $currentTab === $route,
                                    'text-muted hover:bg-white hover:text-brand-950' => $currentTab !== $route,
                                ])>{{ $label }}</a>
                        @endforeach
                    </nav>
                @endunless
            </div>
            <form role="search" method="GET" action="{{ url()->current() }}" x-ref="form" x-on:submit.prevent="apply()" class="space-y-3 px-4 py-4 sm:px-5">
                <div class="flex flex-wrap items-center gap-2">
                    <div class="relative min-w-40 flex-1 sm:max-w-sm">
                        <label for="document-search" class="sr-only">{{ $files ? 'Rechercher un fichier' : 'Rechercher un dossier' }}</label>
                        <x-ui.icon name="search" class="pointer-events-none absolute inset-y-0 left-3 my-auto size-4 text-muted" />
                        <input id="document-search" name="search" type="search" class="ui-input pl-9"
                            value="{{ $search }}" placeholder="{{ $files ? 'Nom du fichier' : 'Nom du dossier' }}">
                    </div>
                    <button type="submit" class="ui-button ui-button-secondary">Rechercher</button>
                    <a class="ui-button ui-button-secondary" href="{{ url()->current() }}">Effacer les filtres</a>
                </div>

                <div class="relative flex flex-wrap items-center gap-2" aria-label="Étiquettes">
                    @foreach (\App\Enums\DocumentLabelCategory::cases() as $category)
                        @php($key = $category->value)
                        <details class="sm:relative" x-on:click.outside="$el.open = false" x-on:keydown.escape="$el.open = false">
                            <summary class="ui-button ui-button-secondary ui-button-small cursor-pointer list-none [&::-webkit-details-marker]:hidden">
                                {{ $category->title() }} <x-ui.icon name="chevron" class="size-4" />
                            </summary>
                            <div @class([
                                'absolute inset-x-0 top-full z-20 mt-1 max-h-52 space-y-1 overflow-y-auto rounded-xl border border-line bg-white p-2 shadow-lg sm:w-56',
                                'sm:left-auto' => $loop->last,
                                'sm:right-auto' => ! $loop->last,
                            ])>
                                @forelse ($labelOptions[$key] as $option)
                                    <label class="flex items-center gap-2 rounded-lg px-2 py-1.5 text-sm hover:bg-slate-50">
                                        <input type="checkbox" name="labels[{{ $key }}][]" value="{{ $option['id'] }}"
                                            @checked(in_array($option['id'], $filters[$key] ?? []))
                                            x-model="selected['{{ $key }}']" x-on:change="$nextTick(() => apply())">
                                        <span class="min-w-0 grow wrap-break-word">{{ $option['name'] }}</span>
                                        <span class="shrink-0 rounded bg-slate-100 px-1.5 py-0.5 text-xs font-semibold tabular-nums"
                                            data-label-count="{{ $key }}-{{ $option['id'] }}"
                                            x-text="labelCounts[@js($key)]?.[{{ $option['id'] }}] ?? 0">{{ $labelCounts[$key][$option['id']] ?? 0 }}</span>
                                    </label>
                                @empty
                                    <p class="p-2 text-sm text-muted">Aucune valeur</p>
                                @endforelse
                            </div>
                        </details>
                    @endforeach
                </div>

                <div class="flex flex-wrap items-center gap-2" x-show="active.length" x-cloak aria-label="Filtres actifs">
                    <template x-for="filter in active" x-bind:key="filter.key">
                        <button type="button" class="document-filter-chip inline-flex items-center gap-1.5 rounded-full bg-brand-700 px-3 py-1 text-sm font-medium text-white"
                            x-on:click="remove(filter)" x-bind:aria-label="'Retirer le filtre ' + filter.name">
                            <span x-text="filter.name"></span><span aria-hidden="true">×</span>
                        </button>
                    </template>
                </div>
                <p class="text-sm text-red-700" role="alert" x-text="error" x-show="error" x-cloak></p>
            </form>

        </section>

        <div x-ref="results" x-bind:aria-busy="loading.toString()" aria-live="polite">
            @include($resultsView)
        </div>
    </div>
@endsection
