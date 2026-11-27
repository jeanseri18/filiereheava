@extends('layouts.apprh')

@section('title', 'Créer une attestation de stage')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Créer une attestation de stage" :back-href="route('attestations_stage.index')" back-label="Attestations de stage" />
    <div class="ui-card">
        <div class="ui-pane">
            @if($errors->any())
            <div class="ui-alert ui-alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif
            <form class="ui-form-fields" action="{{ route('attestations_stage.store') }}" method="POST">
                @csrf
                <div class="ui-field">
                    <label for="id_user">Utilisateur</label>
                    <select name="id_user" id="id_user" class="ui-input">
                        @foreach($users as $user)
                        <option value="{{ $user->id }}">{{ $user->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ui-field">
                    <label for="duree_stage">Durée du stage (en mois)</label>
                    <input type="number" name="duree_stage" id="duree_stage" class="ui-input" required>
                </div>

                <div class="ui-field">
                    <label for="secteur">Secteur</label>
                    <input type="text" name="secteur" id="secteur" class="ui-input" required>
                </div>

                <div class="ui-field">
                    <label for="date_debut">Date de début</label>
                    <input type="date" name="date_debut" id="date_debut" class="ui-input" required>
                </div>

                <div class="ui-field">
                    <label for="date_fin">Date de fin</label>
                    <input type="date" name="date_fin" id="date_fin" class="ui-input" required>
                </div>
                <div class="mb-3">
                    <label for="type_contrat" class="ui-label">Type de contrat</label>
                    <select name="type_contrat" id="type_contrat" class="ui-input">
                        <option value="CDI">CDI</option>
                        <option value="CDD">CDD</option>
                        <option value="Autre">Autre</option>
                    </select>
                </div>
                <div class="ui-field">
                    <label for="lieu">Lieu</label>
                    <input type="text" name="lieu" id="lieu" class="ui-input" required>
                </div>

                <button type="submit" class="ui-button ui-button-primary">Créer l'attestation</button>
            </form>
        </div>
    </div>
</div>

@endsection
