@extends('layouts.inventory')
@section('title', 'Types de matériel')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Types de matériel" :back-href="route('inventory.index')" back-label="Retour à l’inventaire" />
        <x-ui.feedback />
        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <section class="ui-card overflow-hidden">
                <div class="ui-section-head flex items-center gap-2">
                    <x-ui.icon name="tag" class="size-5 text-brand-800" /> <h2 class="text-base">Codes du matériel</h2>
                </div>
                <div class="divide-y divide-line">
                    @foreach ($types as $type)
                        <div class="flex flex-wrap items-center gap-x-3 gap-y-2 p-4 sm:px-6">
                            <span class="ui-badge ui-badge-neutral min-w-12 font-mono">{{ $type->code }}</span>
                            <form action="{{ route('inventory.types.update', $type->code) }}" method="POST"
                                class="flex min-w-0 flex-1 flex-wrap items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="type-{{ $type->code }}" class="sr-only">Nom du type {{ $type->code }}</label>
                                <input id="type-{{ $type->code }}" name="name" value="{{ $type->name }}" maxlength="100" required class="ui-input min-w-38 flex-1">
                                <button type="submit" class="ui-button ui-button-secondary ui-button-small">Enregistrer</button>
                            </form>
                            <a href="{{ route('inventory.index', ['type_code' => $type->code]) }}" class="text-xs font-medium whitespace-nowrap text-muted hover:underline">
                                {{ $counts[$type->code] ?? 0 }} {{ ($counts[$type->code] ?? 0) == 1 ? 'fiche' : 'fiches' }}
                            </a>
                            @if (! isset($official[$type->code]) && ! isset($counts[$type->code]))
                                <form action="{{ route('inventory.types.destroy', $type->code) }}" method="POST"
                                    onsubmit="return confirm('Retirer ce type de matériel ?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ui-button ui-button-danger ui-button-small" aria-label="Supprimer {{ $type->code }}">
                                        <x-ui.icon name="trash" class="size-4" />
                                    </button>
                                </form>
                            @endif
                        </div>
                    @endforeach
                </div>
            </section>
            <section class="ui-card">
                <div class="ui-section-head"><h2 class="text-base">Ajouter un type</h2></div>
                <form action="{{ route('inventory.types.store') }}" method="POST" class="ui-pane">
                    @csrf
                    <div>
                        <label for="new-code" class="ui-label">Code matériel</label>
                        <input id="new-code" name="code" value="{{ old('code') }}" class="ui-input font-mono uppercase" minLength="2" maxlength="10"
                            pattern="[A-Za-z][A-Za-z0-9]{1,9}" placeholder="Ex. OND" required>
                    </div>
                    <div>
                        <label for="new-name" class="ui-label">Nom du type</label>
                        <input id="new-name" name="name" value="{{ old('name') }}" class="ui-input" maxlength="100" placeholder="Ex. Onduleur" required>
                    </div>
                    <button type="submit" class="ui-button ui-button-primary"><x-ui.icon name="plus" class="size-4" /> Ajouter le type</button>
                </form>
            </section>
        </div>
    </div>
@endsection
