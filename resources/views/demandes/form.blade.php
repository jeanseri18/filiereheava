@php
    $editing = $demande !== null;
    $title = $editing ? 'Modifier la demande de congé' : 'Nouvelle demande de congé';
@endphp

<div class="ui-form-page">
    <x-ui.page-heading :title="$title" :back-href="route('demandes.index')" back-label="Demandes de congé" />
    <x-ui.feedback />

    <form method="POST" action="{{ $editing ? route('demandes.update', $demande->id) : route('demandes.store') }}" class="ui-card overflow-hidden">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif
        <input type="hidden" name="nombre_jours_ouvrables" value="{{ old('nombre_jours_ouvrables', $demande?->nombre_jours_ouvrables ?? 1) }}">

        <div class="space-y-7 p-5 sm:p-8">
            <fieldset>
                <legend class="mb-4 w-full border-b border-line pb-2 text-base font-semibold">Période de congé</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="date_debut" class="ui-label">Date de début</label>
                        <input type="date" id="date_debut" name="date_debut" class="ui-input"
                            value="{{ old('date_debut', $demande?->date_debut?->format('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label for="date_fin" class="ui-label">Date de fin</label>
                        <input type="date" id="date_fin" name="date_fin" class="ui-input"
                            value="{{ old('date_fin', $demande?->date_fin?->format('Y-m-d')) }}" required>
                    </div>
                    <div>
                        <label for="nombre_jours_calendaires" class="ui-label">Nombre de jours calendaires</label>
                        <input type="number" id="nombre_jours_calendaires" name="nombre_jours_calendaires" class="ui-input" min="1"
                            value="{{ old('nombre_jours_calendaires', $demande?->nombre_jours_calendaires) }}" required>
                    </div>
                    <div>
                        <label for="adresse_sejour" class="ui-label">Adresse de séjour</label>
                        <input id="adresse_sejour" name="adresse_sejour" class="ui-input"
                            value="{{ old('adresse_sejour', $demande?->adresse_sejour) }}" required>
                    </div>
                    <div class="sm:col-span-2">
                        <label for="motif" class="ui-label">Motif</label>
                        <textarea id="motif" name="motif" class="ui-input" rows="3" required>{{ old('motif', $demande?->motif) }}</textarea>
                    </div>
                </div>
            </fieldset>

            <fieldset>
                <legend class="mb-4 w-full border-b border-line pb-2 text-base font-semibold">Service et intérim</legend>
                <div class="grid gap-4 sm:grid-cols-2">
                    <div>
                        <label for="service_secteur" class="ui-label">Service / Secteur</label>
                        @if ($editing)
                            <input id="service_secteur" name="service_secteur" class="ui-input"
                                value="{{ old('service_secteur', $demande->service_secteur) }}" required>
                        @else
                            <select id="service_secteur" name="service_secteur" class="ui-input" required>
                                @foreach ($services as $service)
                                    <option value="{{ $service->id }}" @selected((string) old('service_secteur') === (string) $service->id)>{{ $service->nom }}</option>
                                @endforeach
                            </select>
                        @endif
                    </div>
                    <div>
                        <label for="id_superieur" class="ui-label">Supérieur hiérarchique</label>
                        <select id="id_superieur" name="id_superieur" class="ui-input">
                            <option value="">Choisir un supérieur</option>
                            @foreach ($superieurs as $superieur)
                                <option value="{{ $superieur->id }}" @selected((string) old('id_superieur', $demande?->id_superieur) === (string) $superieur->id)>{{ $superieur->nom }}</option>
                            @endforeach
                        </select>
                    </div>
                    @foreach ([
                        'nom_interimaire' => 'Personne assurant l’intérim',
                        'qualification_interimaire' => 'Qualification de l’intérimaire',
                        'fonction_interimaire' => 'Fonction de l’intérimaire',
                    ] as $field => $label)
                        <div>
                            <label for="{{ $field }}" class="ui-label">{{ $label }}</label>
                            <input id="{{ $field }}" name="{{ $field }}" class="ui-input" value="{{ old($field, $demande?->{$field}) }}">
                        </div>
                    @endforeach
                </div>
            </fieldset>
        </div>

        <div class="flex flex-wrap justify-end gap-2 border-t border-line bg-canvas/60 px-5 py-4 sm:px-8">
            <a href="{{ route('demandes.index') }}" class="ui-button ui-button-secondary">Annuler</a>
            <button type="submit" class="ui-button ui-button-primary">{{ $editing ? 'Mettre à jour' : 'Soumettre la demande' }}</button>
        </div>
    </form>
</div>
