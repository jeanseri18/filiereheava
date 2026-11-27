@php
    $editing = $document !== null;
    $sharing = old('type_share', $document?->type_share ?? 'public');
    $selectedUsers = array_map('strval', (array) old('users', $document?->shares->pluck('id_user')->filter()->all() ?? []));
    $selectedGroups = array_map('strval', (array) old('groups', $document?->shares->pluck('id_group')->filter()->all() ?? []));
@endphp

<div class="ui-form-page max-w-3xl">
    <x-ui.page-heading :title="$editing ? 'Modifier le dossier' : 'Ajouter un dossier'"
        :back-href="$editing ? route('documents.show', $document) : route('documents.index')"
        :back-label="$editing ? 'Retour au dossier' : 'Dossiers et fichiers'" />
    <x-ui.feedback />

    <form class="ui-card space-y-6 p-5 sm:p-7" method="POST" enctype="multipart/form-data"
        action="{{ $editing ? route('documents.update', $document) : route('documents.store') }}"
        x-data="{ sharing: @js($sharing) }">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="nom" class="ui-label">Nom du dossier</label>
            <input id="nom" name="nom" class="ui-input" value="{{ old('nom', $document?->nom) }}" maxlength="255" required>
        </div>

        <fieldset class="rounded-xl border border-line px-4 py-4">
            <legend class="px-1 text-sm font-semibold text-ink">Étiquettes</legend>
            @include('documents.label-fields', ['entry' => $document])
        </fieldset>

        <x-ui.document-upload id="document-files" />
        <p class="-mt-4 text-sm text-muted">Les fichiers ajoutés ici reprennent les étiquettes du dossier.</p>
        @if ($editing && $document->attachmentCount())
            <a class="inline-flex items-center gap-1.5 text-sm font-semibold text-brand-800 hover:underline"
                href="{{ route('documents.show', $document) }}#fichiers">
                <x-ui.icon name="file" class="size-4" /> Voir les fichiers déjà associés
            </a>
        @endif

        <div>
            <label for="type_share" class="ui-label">Type de partage</label>
            <select id="type_share" name="type_share" class="ui-input" x-model="sharing" required>
                <option value="public" @selected($sharing === 'public')>Public</option>
                <option value="privé" @selected($sharing === 'privé')>Privé</option>
                <option value="groupe" @selected($sharing === 'groupe')>Groupe</option>
            </select>
        </div>
        <fieldset x-show="sharing === 'privé'" x-bind:disabled="sharing !== 'privé'" x-cloak>
            <x-ui.choice-list name="users" label="Utilisateurs" :options="$users" :selected="$selectedUsers" />
        </fieldset>
        <fieldset x-show="sharing === 'groupe'" x-bind:disabled="sharing !== 'groupe'" x-cloak>
            <x-ui.choice-list name="groups" label="Groupes" :options="$groups" :selected="$selectedGroups" />
        </fieldset>

        <div class="ui-form-actions">
            <a href="{{ $editing ? route('documents.show', $document) : route('documents.index') }}" class="ui-button ui-button-secondary">Annuler</a>
            <button type="submit" class="ui-button ui-button-primary">{{ $editing ? 'Enregistrer les modifications' : 'Créer le dossier' }}</button>
        </div>
    </form>
</div>
