@extends('layouts.app')
@section('title', $file->exists ? 'Modifier le fichier' : 'Ajouter un fichier')

@section('content')
    @php
        $editing = $file->exists;
        $back = $editing ? route('documents.files.detail', $file) : route('documents.files.index');
        $folder = old('document_id', $selectedFolder);
        $folder = is_scalar($folder) ? (string) $folder : '';
        $sharing = old('type_share', $file->type_share);
        $sharing = in_array($sharing, \App\Models\DocumentFile::SHARING_TYPES, true) ? $sharing : 'privé';
        $selectedUsers = collect((array) old('users', $editing ? $file->sharedUsers->modelKeys() : []))
            ->filter(fn ($id) => is_scalar($id))->map(fn ($id) => (string) $id)->all();
        $selectedGroups = collect((array) old('groups', $editing ? $file->sharedGroups->modelKeys() : []))
            ->filter(fn ($id) => is_scalar($id))->map(fn ($id) => (string) $id)->all();
    @endphp
    <div class="ui-page mx-auto max-w-5xl">
        <x-ui.page-heading :title="$editing ? 'Modifier le fichier' : 'Ajouter un fichier'"
            :back-href="$back" :back-label="$editing ? 'Retour au fichier' : 'Fichiers'" />
        <x-ui.feedback />

        <form method="POST" action="{{ $editing ? route('documents.files.update', $file) : route('documents.files.attach') }}"
            enctype="multipart/form-data" class="space-y-5" x-data="{ folder: @js($folder), sharing: @js($sharing) }">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif
            <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
                <section class="ui-card" aria-labelledby="file-selection">
                    <div class="ui-section-head flex items-center gap-2">
                        <x-ui.icon name="file" class="size-5 text-brand-800" />
                        <h2 id="file-selection" class="text-base">{{ $editing ? 'Emplacement' : 'Importation' }}</h2>
                    </div>
                    <div class="ui-pane">
                        @if ($editing)
                            <p class="wrap-break-word font-semibold">{{ $file->name }}</p>
                        @else
                            <x-ui.document-upload id="single-document-file" :multiple="false" :required="true" />
                        @endif
                        <div>
                            <label for="document_id" class="ui-label">Dossier <span class="font-normal text-muted">(facultatif)</span></label>
                            <select id="document_id" name="document_id" class="ui-input" x-model="folder">
                                <option value="">Aucun dossier · fichier indépendant</option>
                                @foreach ($folders as $option)
                                    <option value="{{ $option->id }}" @selected($folder === (string) $option->id)>
                                        {{ $option->nom }} · #{{ $option->id }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-2 text-sm text-muted" x-show="folder" x-cloak>Ce fichier suit les droits d’accès du dossier sélectionné.</p>
                        </div>
                        <fieldset class="space-y-4 border-t border-line pt-4" x-show="!folder" x-bind:disabled="Boolean(folder)">
                            <div>
                                <label for="type_share" class="ui-label">Type de partage</label>
                                <select id="type_share" name="type_share" class="ui-input" x-model="sharing" required>
                                    @foreach (\App\Models\DocumentFile::SHARING_TYPES as $mode)
                                        <option value="{{ $mode }}" @selected($sharing === $mode)>{{ \Illuminate\Support\Str::ucfirst($mode) }}</option>
                                    @endforeach
                                </select>
                                <p x-show="sharing === 'public'" x-cloak class="mt-2 text-sm text-muted">Visible par tous les utilisateurs connectés.</p>
                                <p x-show="sharing === 'privé'" x-cloak class="mt-2 text-sm text-muted">Visible par toi, les administrateurs et les personnes que tu sélectionnes.</p>
                                <p x-show="sharing === 'groupe'" x-cloak class="mt-2 text-sm text-muted">Visible par toi, les administrateurs et les membres des groupes sélectionnés.</p>
                            </div>
                            <fieldset x-show="sharing === 'privé'" x-bind:disabled="sharing !== 'privé'" x-cloak>
                                <x-ui.choice-list name="users" label="Personnes autorisées (facultatif)" :options="$users" :selected="$selectedUsers" />
                            </fieldset>
                            <fieldset x-show="sharing === 'groupe'" x-bind:disabled="sharing !== 'groupe'" x-cloak>
                                <x-ui.choice-list name="groups" label="Groupes autorisés" :options="$groups" :selected="$selectedGroups" />
                                @if ($groups->isEmpty())
                                    <a class="mt-2 inline-block text-sm font-semibold text-brand-800 underline" href="{{ route('share_groups.create') }}">
                                        Créer un groupe de partage
                                    </a>
                                @endif
                            </fieldset>
                        </fieldset>
                    </div>
                </section>

                <section class="ui-card" aria-labelledby="file-classification">
                    <div class="ui-section-head flex items-center gap-2">
                        <x-ui.icon name="tag" class="size-5 text-brand-800" />
                        <h2 id="file-classification" class="text-base">Étiquettes</h2>
                    </div>
                    <div class="ui-pane">
                        @include('documents.label-fields', ['entry' => $file])
                    </div>
                </section>
            </div>
            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ $back }}" class="ui-button ui-button-secondary">Annuler</a>
                <button type="submit" class="ui-button ui-button-primary">
                    <x-ui.icon :name="$editing ? 'check' : 'plus'" class="size-4" />
                    {{ $editing ? 'Enregistrer le fichier' : 'Ajouter le fichier' }}
                </button>
            </div>
        </form>
    </div>
@endsection
