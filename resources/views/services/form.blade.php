@php($editing = $service !== null)

<div class="ui-form-page max-w-2xl">
    <x-ui.page-heading :title="$editing ? 'Modifier le service ou le département' : 'Ajouter un service ou un département'"
        :back-href="route('services.index')" back-label="Services ou départements" />
    <x-ui.feedback />

    <form class="ui-card ui-pane" action="{{ $editing ? route('services.update', $service) : route('services.store') }}" method="POST">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <div>
            <label for="nom" class="ui-label">Nom du service ou du département</label>
            <input type="text" name="nom" id="nom" class="ui-input" maxlength="255"
                value="{{ old('nom', $service?->nom) }}" required>
        </div>

        <div class="ui-form-actions">
            <a href="{{ route('services.index') }}" class="ui-button ui-button-secondary">Annuler</a>
            <button type="submit" class="ui-button ui-button-primary">{{ $editing ? 'Enregistrer' : 'Ajouter' }}</button>
        </div>
    </form>
</div>
