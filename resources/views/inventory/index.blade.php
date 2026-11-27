@extends('layouts.inventory')
@section('title', 'Inventaire général')

@section('content')
    @php
        $checkingQuantities = ($filters['review'] ?? null) === 'quantity';
        $otherFilters = \Illuminate\Support\Arr::except($filters, ['scope']);
        $tabs = ['' => 'Tout le matériel'];
        foreach (\App\Enums\InventoryScope::cases() as $tabScope) {
            $tabs[$tabScope->value] = $tabScope->label();
        }
    @endphp
    <div class="ui-page">
        <header class="rounded-2xl bg-linear-to-br from-brand-800 to-brand-700 p-5 text-white sm:p-7">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-3 sm:gap-4">
                    <span class="grid size-12 shrink-0 place-items-center rounded-xl border border-white/35 bg-white/10">
                        <x-ui.icon name="archive" class="size-6" />
                    </span>
                    <div>
                        <h1 class="text-white">Inventaire général</h1>
                        <p class="mt-1 text-sm">Équipements et mobilier des secteurs FPH-CI</p>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2">
                    <a href="{{ route('inventory.import.create') }}" class="ui-button border-white/50 text-white hover:bg-white/10">
                        <x-ui.icon name="file" class="size-4" /> Importer Excel
                    </a>
                    <a href="{{ route('inventory.create', ['scope' => $scope?->value]) }}" class="ui-button bg-white text-brand-950 hover:bg-slate-50">
                        <x-ui.icon name="plus" class="size-4" /> Ajouter du matériel
                    </a>
                </div>
            </div>
            <dl class="mt-6 grid grid-cols-2 gap-2 sm:grid-cols-4 sm:gap-3">
                @foreach (['records' => 'Fiches', 'devices' => 'Unités recensées', 'sectors' => 'Secteurs', 'unconfirmed' => 'Quantités à vérifier'] as $key => $label)
                    <div class="flex flex-col-reverse gap-1 rounded-xl border border-white/25 bg-white/10 p-3 sm:p-4">
                        <dt class="text-xs font-medium sm:text-sm">{{ $label }}</dt>
                        <dd class="text-2xl font-semibold tabular-nums sm:text-3xl">{{ number_format($counts->$key, 0, ',', ' ') }}</dd>
                    </div>
                @endforeach
            </dl>
        </header>
        <x-ui.feedback />

        <nav aria-label="Périmètre de l’inventaire" class="ui-card grid grid-cols-2 gap-1.5 p-1.5 xl:grid-cols-4">
            @foreach ($tabs as $key => $label)
                @php
                    $active = ($scope?->value ?? '') === $key;
                    $total = $key === '' ? $scopeCounts->sum() : ($scopeCounts[$key] ?? 0);
                @endphp
                <a href="{{ route('inventory.index', $otherFilters + ['scope' => $key ?: null]) }}"
                    @if ($active) aria-current="page" @endif
                    @class([
                        'flex min-h-12 min-w-0 flex-wrap items-center justify-between gap-x-2 gap-y-1 rounded-xl px-3 py-2 text-sm font-semibold transition-colors',
                        'bg-brand-800 text-white' => $active,
                        'text-ink hover:bg-canvas' => ! $active,
                    ])>
                    <span>{{ $label }}</span>
                    <span @class(['rounded-md px-2 py-0.5 text-xs tabular-nums', 'bg-white/15' => $active, 'bg-slate-100 text-muted' => ! $active])>
                        {{ number_format($total, 0, ',', ' ') }}
                    </span>
                </a>
            @endforeach
        </nav>

        <form action="{{ route('inventory.index') }}" method="GET" role="search" aria-label="Filtrer l’inventaire"
            class="ui-card space-y-4 p-4 sm:p-5">
            @if ($scope)
                <input type="hidden" name="scope" value="{{ $scope->value }}">
            @endif
            <div class="flex flex-wrap items-end gap-2.5">
                <div class="min-w-0 grow basis-54">
                    <label for="inventory-q" class="ui-label">Rechercher du matériel</label>
                    <div class="relative">
                        <x-ui.icon name="search" class="pointer-events-none absolute top-1/2 left-3 size-4 -translate-y-1/2 text-muted" />
                        <input type="search" class="ui-input pl-9" name="q" id="inventory-q" maxlength="150"
                            placeholder="Désignation, code, n° de série, immatriculation…" value="{{ $filters['q'] ?? '' }}">
                    </div>
                </div>
                <button type="submit" class="ui-button ui-button-primary min-h-11">Filtrer</button>
                @if (array_filter($otherFilters, fn ($value) => filled($value)))
                    <a href="{{ route('inventory.index', ['scope' => $scope?->value]) }}" class="ui-button ui-button-secondary min-h-11">Réinitialiser</a>
                @endif
            </div>
            <div class="grid grid-cols-2 gap-2.5 md:grid-cols-3 xl:grid-cols-5">
                @foreach ([
                    'sector_code' => ['Secteur', $sectors, 'Tous les secteurs'],
                    'type_code' => ['Type', $types, 'Tous les types'],
                    'category' => ['Catégorie', $categories->mapWithKeys(fn ($label) => [$label => $label]), 'Toutes les catégories'],
                    'condition' => ['État', $conditions->mapWithKeys(fn ($label) => [$label => $label]), 'Tous les états'],
                    'review' => ['À compléter', ['type' => 'Sans type matériel', 'quantity' => 'Quantité à vérifier'], 'Toutes les fiches'],
                ] as $field => [$label, $options, $placeholder])
                    <div class="min-w-0">
                        <label class="ui-label" for="filter-{{ $field }}">{{ $label }}</label>
                        <select class="ui-input" name="{{ $field }}" id="filter-{{ $field }}">
                            <option value="">{{ $placeholder }}</option>
                            @foreach ($options as $value => $name)
                                <option value="{{ $value }}" @selected(($filters[$field] ?? null) === $value)>{{ $name }}@if (in_array($field, ['sector_code', 'type_code'])) · {{ $value }}@endif</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
            </div>
        </form>

        <section class="ui-card overflow-hidden" aria-labelledby="inventory-table-title">
            <div class="ui-section-head flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 id="inventory-table-title" class="text-lg">{{ $checkingQuantities ? 'Quantités à vérifier' : 'Matériel recensé' }}</h2>
                    <p class="mt-0.5 text-sm font-normal text-muted">{{ $items->total() }} {{ $items->total() === 1 ? 'fiche' : 'fiches' }}</p>
                </div>
                <a href="{{ route('inventory.export', $filters) }}" class="ui-button ui-button-secondary">
                    <x-ui.icon name="download" class="size-4" /> Exporter en CSV
                </a>
            </div>
            @if ($items->isNotEmpty())
                <div class="ui-table-scroll">
                    <table class="ui-table min-w-178">
                        <thead>
                            <tr>
                                <th scope="col">Désignation</th>
                                <th scope="col">Secteur</th>
                                @if ($checkingQuantities)
                                    <th scope="col">Quantité d’origine</th>
                                @else
                                    <th scope="col">Code individuel</th>
                                @endif
                                <th scope="col">État</th>
                                <th scope="col"><span class="sr-only">Actions</span></th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($items as $item)
                                @php
                                    $conditionClass = match ($item->condition) {
                                        'Très bon', 'Bon' => 'ui-badge-success',
                                        'Moyen', 'Bon et mauvais' => 'ui-badge-warning',
                                        'Mauvais', 'Hors service', 'Inexistant' => 'ui-badge-danger',
                                        default => 'ui-badge-neutral',
                                    };
                                @endphp
                                <tr>
                                    <td class="min-w-48">
                                        <a href="{{ route('inventory.show', $item) }}" class="font-semibold text-ink hover:text-brand-800 hover:underline">{{ $item->designation }}</a>
                                        <div class="mt-1 flex flex-wrap items-center gap-1.5">
                                            <span class="text-xs text-muted">{{ $item->category }}</span>
                                            @if (! $scope)
                                                @include('inventory.scope-badge', ['scope' => $item->scope])
                                            @endif
                                        </div>
                                    </td>
                                    <td class="text-sm font-medium">{{ $sectors[$item->sector_code] }}</td>
                                    @if ($checkingQuantities)
                                        <td class="font-semibold tabular-nums">{{ $item->quantity ?? 'Non renseignée' }}</td>
                                    @elseif ($item->code())
                                        <td><span class="ui-badge ui-badge-neutral font-mono">{{ $item->code() }}</span></td>
                                    @else
                                        <td><span class="ui-badge ui-badge-warning">Quantité à vérifier</span></td>
                                    @endif
                                    <td><span class="ui-badge {{ $conditionClass }}">{{ $item->condition ?? 'Non renseigné' }}</span></td>
                                    <td>
                                        <div class="flex justify-end gap-1.5">
                                            <a href="{{ route('inventory.show', $item) }}" class="ui-button ui-button-secondary ui-button-small"
                                                aria-label="Ouvrir la fiche {{ $item->id }}" title="Ouvrir la fiche"><x-ui.icon name="eye" class="size-4" /></a>
                                            <a href="{{ route('inventory.edit', $item) }}" class="ui-button ui-button-secondary ui-button-small"
                                                aria-label="Modifier la fiche {{ $item->id }}" title="Modifier la fiche"><x-ui.icon name="edit" class="size-4" /></a>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <x-ui.empty-state icon="archive" title="Aucune fiche à afficher" description="Modifie les filtres ou ajoute du matériel à l’inventaire." />
            @endif
        </section>
        {{ $items->onEachSide(1)->links('documents.pagination', ['entryName' => 'fiches']) }}
    </div>
@endsection
