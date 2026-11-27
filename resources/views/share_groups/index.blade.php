@extends('layouts.app')
@section('title', 'Groupes de partage')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Groupes de partage">
            <x-slot:actions>
                <a href="{{ route('share_groups.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Créer un groupe
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <form method="GET" action="{{ route('share_groups.index') }}" role="search"
            class="ui-card flex flex-wrap items-center gap-2 p-4 sm:px-5" aria-label="Recherche de groupes">
            <div class="relative min-w-44 flex-1 sm:max-w-sm">
                <label for="group-search" class="sr-only">Nom du groupe</label>
                <x-ui.icon name="search" class="pointer-events-none absolute inset-y-0 left-3 my-auto size-4 text-muted" />
                <input type="search" id="group-search" name="search" class="ui-input pl-9"
                    value="{{ $search }}" maxlength="255" placeholder="Rechercher un groupe">
            </div>
            <button type="submit" class="ui-button ui-button-secondary">Rechercher</button>
            @if ($search !== '')
                <a href="{{ route('share_groups.index') }}" class="ui-button ui-button-secondary">Effacer</a>
            @endif
            <p class="w-full text-sm font-medium text-muted sm:ml-auto sm:w-auto">
                {{ $groups->total() }} {{ $groups->total() === 1 ? 'groupe' : 'groupes' }}
            </p>
        </form>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($groups as $group)
                <article class="ui-card flex flex-col overflow-hidden transition-colors hover:border-brand-300">
                    <div class="flex flex-1 items-start gap-3.5 p-5">
                        <span class="ui-icon-box size-11"><x-ui.icon name="users" class="size-5" /></span>
                        <div class="min-w-0">
                            <h2 class="wrap-break-word text-base">{{ $group->nom }}</h2>
                            <p class="mt-1 text-sm text-muted">
                                {{ $group->members_count }} {{ $group->members_count === 1 ? 'membre' : 'membres' }}
                            </p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center justify-between gap-3 border-t border-line px-5 py-3.5">
                        <div class="flex items-center" aria-hidden="true">
                            @foreach ($group->members as $member)
                                <x-ui.avatar :name="$member->nom" :src="$member->profilePhotoUrl()"
                                    class="size-8 text-xs ring-2 ring-white not-first:-ml-2" />
                            @endforeach
                            @if ($group->members_count > $group->members->count())
                                <span class="-ml-2 grid size-8 place-items-center rounded-full bg-slate-100 text-xs font-semibold text-ink ring-2 ring-white">
                                    +{{ $group->members_count - $group->members->count() }}
                                </span>
                            @endif
                        </div>
                        <a href="{{ route('share_groups.show', $group) }}" class="ui-button ui-button-secondary ui-button-small ml-auto"
                            aria-label="Voir les membres du groupe {{ $group->nom }}">
                            Voir les membres <x-ui.icon name="arrow-right" class="size-4" />
                        </a>
                    </div>
                </article>
            @empty
                <div class="ui-card col-span-full">
                    <x-ui.empty-state icon="users" :title="$search !== '' ? 'Aucun groupe trouvé' : 'Aucun groupe de partage'" />
                </div>
            @endforelse
        </div>
        {{ $groups->onEachSide(1)->links('documents.pagination', ['entryName' => 'groupes']) }}
    </div>
@endsection
