@extends('layouts.app')
@section('title', $group->nom)

@section('content')
    <div class="ui-page" x-data>
        <x-ui.archive-entry-heading :title="$group->nom" kind="Groupe de partage" icon="users"
            :back-href="route('share_groups.index')" back-label="Groupes de partage">
            <x-slot:meta>
                <span>{{ $group->members->count() }} {{ $group->members->count() === 1 ? 'membre' : 'membres' }}</span>
                @if ($group->creator)
                    <span>· Créé par {{ $group->creator->nom }}</span>
                @endif
            </x-slot:meta>
            @if ($canManage && $users->isNotEmpty())
                <x-slot:actions>
                    <button type="button" x-on:click.stop="$refs.memberDialog.showModal()" aria-haspopup="dialog" aria-controls="ajout-membre"
                        class="ui-button bg-white text-brand-950 hover:bg-slate-50">
                        <x-ui.icon name="plus" class="size-4" /> Ajouter un membre
                    </button>
                </x-slot:actions>
            @endif
        </x-ui.archive-entry-heading>
        <x-ui.feedback />

        <section class="min-w-0 space-y-3" aria-labelledby="group-members">
            <h2 id="group-members" class="text-lg">Membres du groupe</h2>
            @if ($group->members->isEmpty())
                <div class="ui-card">
                    <x-ui.empty-state icon="users" title="Aucun membre dans ce groupe" />
                </div>
            @else
                <ul class="grid gap-4 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-4" role="list">
                    @foreach ($group->members as $member)
                        <li class="ui-card flex min-w-0 flex-col">
                            <div class="flex min-w-0 flex-1 items-start gap-3 p-4 sm:p-5">
                                <x-ui.avatar :name="$member->nom" :src="$member->profilePhotoUrl()" class="size-13 text-lg" />
                                <div class="min-w-0">
                                    <h3 class="wrap-break-word text-sm leading-snug">{{ $member->nom }}</h3>
                                    @if (filled($member->fonction))
                                        <p class="mt-1 wrap-break-word text-sm font-medium">{{ $member->fonction }}</p>
                                    @endif
                                    @if (filled($member->service?->nom))
                                        <p class="mt-1 wrap-break-word text-sm text-muted">{{ $member->service->nom }}</p>
                                    @endif
                                </div>
                            </div>
                            @if (auth()->user()->can('manage-users') || $canManage || auth()->id() == $member->id)
                                <div class="flex flex-wrap items-center gap-2 border-t border-line px-4 py-3 sm:px-5">
                                    @can('manage-users')
                                        <a href="{{ route('users.show', $member) }}" class="ui-button ui-button-secondary ui-button-small"
                                            aria-label="Voir le profil de {{ $member->nom }}">
                                            <x-ui.icon name="person" class="size-4" /> Voir le profil
                                        </a>
                                    @else
                                        @if (auth()->id() == $member->id)
                                            <a href="{{ route('profile.edit') }}" class="ui-button ui-button-secondary ui-button-small">Mon profil</a>
                                        @endif
                                    @endcan
                                    @if ($canManage || auth()->id() == $member->id)
                                        <form action="{{ route('share_groups.removeMember', [$group, $member]) }}" method="POST" class="ml-auto">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ui-button ui-button-danger ui-button-small"
                                                aria-label="Retirer {{ $member->nom }} du groupe" title="Retirer du groupe">
                                                <x-ui.icon name="trash" class="size-4" />
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            @endif
                        </li>
                    @endforeach
                </ul>
            @endif
        </section>

        @if ($canManage && $users->isNotEmpty())
            <dialog id="ajout-membre" x-ref="memberDialog" aria-labelledby="add-member"
                x-init="if (@js($errors->has('id_user')) || window.location.hash === '#ajout-membre') $nextTick(() => $el.showModal())"
                class="m-auto max-h-[90dvh] w-11/12 max-w-lg overflow-y-auto rounded-2xl bg-white text-ink shadow-2xl backdrop:bg-brand-950/65">
                <div class="flex items-start justify-between gap-4 bg-linear-to-br from-brand-900 to-brand-700 p-5 text-white sm:p-6">
                    <div class="flex min-w-0 items-center gap-3.5">
                        <span class="grid size-11 shrink-0 place-items-center rounded-xl border border-white/35 bg-white/10">
                            <x-ui.icon name="users" class="size-5" />
                        </span>
                        <div class="min-w-0">
                            <h2 id="add-member" class="text-lg font-semibold text-white">Ajouter un membre</h2>
                            <p class="mt-0.5 wrap-break-word text-sm text-white">{{ $group->nom }}</p>
                        </div>
                    </div>
                    <button type="button" x-on:click="$refs.memberDialog.close()" aria-label="Fermer"
                        class="grid size-9 shrink-0 place-items-center rounded-lg border border-white/30 text-white hover:bg-white/15 focus-visible:outline-white">
                        <x-ui.icon name="close" class="size-4" />
                    </button>
                </div>
                <form action="{{ route('share_groups.addMember', $group) }}" method="POST" x-data="groupMemberPicker"
                    x-on:submit="if (ready && !selectedId) { $event.preventDefault(); $refs.search.focus(); show() }">
                    @csrf
                    <div class="px-5 py-5 sm:px-6">
                        <label for="id_user" x-bind:for="ready ? 'member-search' : 'id_user'" class="ui-label">Utilisateur</label>
                        <select name="id_user" id="id_user" class="ui-input" required
                            x-model="selectedId" x-bind:hidden="ready" x-bind:required="!ready"
                            @error('id_user') aria-invalid="true" aria-describedby="id-user-error" @enderror>
                            <option value="">Choisir un utilisateur</option>
                            @foreach ($users as $candidate)
                                <option value="{{ $candidate->id }}" @selected(old('id_user') == $candidate->id)>{{ $candidate->nom }}</option>
                            @endforeach
                        </select>
                        <div x-cloak x-show="ready" x-on:click.outside="close()"
                            x-on:focusout="if (!$el.contains($event.relatedTarget)) close()">
                            <div class="relative">
                                <x-ui.icon name="search" class="pointer-events-none absolute inset-y-0 left-3 my-auto size-4 text-muted" />
                                <input id="member-search" type="text" role="combobox" autocomplete="off" autofocus x-ref="search"
                                    aria-autocomplete="list" aria-controls="member-options" aria-expanded="false" x-bind:aria-expanded="open.toString()"
                                    x-bind:aria-activedescendant="activeOption ? 'member-option-' + activeOption.id : null"
                                    @error('id_user') aria-invalid="true" aria-describedby="id-user-error" @enderror
                                    placeholder="Rechercher par nom" class="ui-input pl-9 pr-11"
                                    x-bind:value="query" x-on:input="change($event.target.value)" x-on:focus="show()" x-on:click="show()"
                                    x-on:keydown.down.prevent="move(1)" x-on:keydown.up.prevent="move(-1)"
                                    x-on:keydown.enter="if (open || !selectedId) { $event.preventDefault(); choose(activeOption) }"
                                    x-on:keydown.escape="if (open) { $event.preventDefault(); $event.stopPropagation(); close() }">
                                <button x-show="query" type="button" x-on:click="clear()" aria-label="Effacer le choix"
                                    class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-lg text-muted hover:text-ink">
                                    <x-ui.icon name="close" class="size-4" />
                                </button>
                                <x-ui.icon name="chevron" class="pointer-events-none absolute inset-y-0 right-3 my-auto size-4 text-muted"
                                    x-show="!query" x-bind:class="open && 'rotate-180'" />
                            </div>
                            <div x-show="open" class="mt-2 rounded-xl border border-line bg-white p-1.5">
                                <ul id="member-options" role="listbox" aria-label="Utilisateurs disponibles"
                                    x-ref="options" class="max-h-48 space-y-0.5 overflow-y-auto overscroll-contain">
                                    <template x-for="(option, index) in matches" x-bind:key="option.id">
                                        <li role="option" x-bind:id="'member-option-' + option.id" x-bind:aria-selected="option.id === selectedId"
                                            class="flex cursor-pointer items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm"
                                            x-bind:class="index === activeIndex ? 'bg-brand-700 text-white' : 'text-ink'"
                                            x-on:mouseenter="activeIndex = index" x-on:mousedown.prevent x-on:click="choose(option)">
                                            <span class="min-w-0 wrap-break-word" x-text="option.name"></span>
                                            <x-ui.icon name="check" class="size-4" x-show="option.id === selectedId" />
                                        </li>
                                    </template>
                                </ul>
                                <p x-show="!matches.length" role="status" class="p-3 text-sm text-muted">Aucun utilisateur trouvé.</p>
                            </div>
                        </div>
                        @error('id_user')
                            <p id="id-user-error" class="mt-1 text-sm text-red-700">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="flex flex-wrap justify-end gap-2 border-t border-line bg-canvas px-5 py-4 sm:px-6">
                        <button type="button" x-on:click="$refs.memberDialog.close()" class="ui-button ui-button-secondary">Annuler</button>
                        <button type="submit" x-bind:disabled="ready && !selectedId" class="ui-button ui-button-primary">
                            <x-ui.icon name="plus" class="size-4" /> Ajouter au groupe
                        </button>
                    </div>
                </form>
            </dialog>
        @endif
    </div>
@endsection
