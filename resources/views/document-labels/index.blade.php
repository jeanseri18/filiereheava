@extends('layouts.app')
@section('title', 'Étiquettes')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Étiquettes" description="Gère les valeurs utilisées pour classer les dossiers et les fichiers." />
        <x-ui.feedback />

        <nav aria-label="Catégories d’étiquettes" class="ui-card flex flex-wrap gap-2 p-3">
            @foreach (\App\Enums\DocumentLabelCategory::cases() as $tab)
                <a href="{{ route('document-labels.index', $tab->value) }}"
                    @if ($tab === $category) aria-current="page" @endif
                    @class([
                        'rounded-lg px-3 py-2 text-sm font-semibold',
                        'bg-brand-700 text-white' => $tab === $category,
                        'text-ink hover:bg-slate-50' => $tab !== $category,
                    ])>{{ $tab->title() }}</a>
            @endforeach
        </nav>

        <section class="ui-card" aria-labelledby="label-values">
            <div class="ui-section-head"><h2 id="label-values" class="text-base">{{ $category->title() }}</h2></div>

            <form action="{{ route('document-labels.store', $category->value) }}" method="POST" class="flex flex-wrap items-end gap-2 border-b border-line p-4 sm:px-6">
                @csrf
                <div class="w-full sm:max-w-sm">
                    <label for="new-value" class="ui-label">Nouvelle valeur</label>
                    <input id="new-value" name="name" class="ui-input" maxlength="{{ $category === \App\Enums\DocumentLabelCategory::Year ? 4 : 255 }}"
                        @if ($category === \App\Enums\DocumentLabelCategory::Year) inputmode="numeric" placeholder="2026" @endif required>
                </div>
                <button type="submit" class="ui-button ui-button-primary"><x-ui.icon name="plus" class="size-4" /> Ajouter</button>
            </form>

            @if ($values->isEmpty())
                <x-ui.empty-state icon="tag" title="Aucune valeur enregistrée" description="Ajoute une valeur pour la proposer dans les formulaires de classement." />
            @else
                <ul class="divide-y divide-line">
                    @foreach ($values as $value)
                        <li x-data="{ editing: false }" class="space-y-3 px-4 py-3 sm:px-6">
                            <div class="flex flex-wrap items-center justify-between gap-2">
                                <div class="flex min-w-0 flex-wrap items-center gap-2">
                                    <span class="wrap-break-word text-sm font-semibold">{{ $value['name'] }}</span>
                                    <span class="ui-badge {{ $value['active'] ? 'ui-badge-success' : 'ui-badge-neutral' }}">{{ $value['active'] ? 'Active' : 'Désactivée' }}</span>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <button type="button" class="ui-button ui-button-secondary ui-button-small" x-bind:aria-expanded="editing.toString()"
                                        x-on:click="editing = !editing; if (editing) $nextTick(() => $refs.name.focus())">Renommer</button>
                                    <form method="POST" action="{{ route('document-labels.active', [$category->value, $value['id']]) }}">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="active" value="{{ $value['active'] ? '0' : '1' }}">
                                        <button type="submit" class="ui-button ui-button-secondary ui-button-small">{{ $value['active'] ? 'Désactiver' : 'Réactiver' }}</button>
                                    </form>
                                </div>
                            </div>
                            <form method="POST" action="{{ route('document-labels.update', [$category->value, $value['id']]) }}"
                                class="flex flex-wrap items-end gap-2" x-show="editing" x-cloak>
                                @csrf
                                @method('PATCH')
                                <div class="w-full sm:max-w-sm">
                                    <label for="value-{{ $value['id'] }}" class="ui-label">Nouveau nom</label>
                                    <input id="value-{{ $value['id'] }}" x-ref="name" name="name" value="{{ $value['name'] }}" class="ui-input"
                                        maxlength="{{ $category === \App\Enums\DocumentLabelCategory::Year ? 4 : 255 }}" required>
                                </div>
                                <button type="submit" class="ui-button ui-button-primary">Enregistrer</button>
                            </form>
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>
    </div>
@endsection
