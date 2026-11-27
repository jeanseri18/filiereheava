@extends('layouts.apprh')

@section('title', 'Modifier l’attestation de stage')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier l’attestation de stage" :back-href="route('attestations_stage.index')" back-label="Attestations de stage" />
    <div class="ui-card">
        <div class="ui-pane"><!-- Affichage des erreurs de validation -->
@if($errors->any())
                <div class="ui-alert ui-alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

        <form class="ui-form-fields" action="{{ route('attestations_stage.update', $attestation->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="ui-field">
                <label for="id_user">Utilisateur</label>
                <select name="id_user" id="id_user" class="ui-input">
                    @foreach($users as $user)
                        <option value="{{ $user->id }}" @if($user->id == $attestation->id_user) selected @endif>
                            {{ $user->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="ui-field">
                <label for="duree_stage">Durée du stage (en mois)</label>
                <input type="number" name="duree_stage" id="duree_stage" class="ui-input" value="{{ $attestation->duree_stage }}" required>
            </div>

            <div class="ui-field">
                <label for="secteur">Secteur</label>
                <input type="text" name="secteur" id="secteur" class="ui-input" value="{{ $attestation->secteur }}" required>
            </div>

            <div class="ui-field">
                <label for="date_debut">Date de début</label>
                <input type="date" name="date_debut" id="date_debut" class="ui-input" value="{{ $attestation->date_debut }}" required>
            </div>

            <div class="ui-field">
                <label for="date_fin">Date de fin</label>
                <input type="date" name="date_fin" id="date_fin" class="ui-input" value="{{ $attestation->date_fin }}" required>
            </div>

            <div class="ui-field">
                <label for="lieu">Lieu</label>
                <input type="text" name="lieu" id="lieu" class="ui-input" value="{{ $attestation->lieu }}" required>
            </div>
            <div class="mb-3">
            <label for="type_contrat" class="ui-label">Type de contrat</label>
            <select name="type_contrat" id="type_contrat" class="ui-input">
                <option value="CDI" {{ $attestation->type_contrat == 'CDI' ? 'selected' : '' }}>CDI</option>
                <option value="CDD" {{ $attestation->type_contrat == 'CDD' ? 'selected' : '' }}>CDD</option>
                <option value="Autre" {{ $attestation->type_contrat == 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>

            <button type="submit" class="ui-button ui-button-primary">Mettre à jour l'attestation</button>
        </form>
        </div>
    </div>
</div>

@endsection
