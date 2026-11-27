@extends('layouts.apprh')

@section('title', 'Créer une attestation de travail')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Créer une attestation de travail" :back-href="route('attestations_travail.index')" back-label="Attestations de travail" />
    <div class="ui-card">
        <div class="ui-pane">

            <!-- Affichage des erreurs de validation -->
            @if($errors->any())
                <div class="ui-alert ui-alert-danger">
                    <ul>
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    <form class="ui-form-fields" action="{{ route('attestations_travail.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Utilisateur</label>
            <select name="id_user" class="ui-input" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->nom }}</option>
                @endforeach
            </select>
        </div>


        <div class="mb-3">
            <label>Date d'embauche</label>
            <input type="date" name="date_embauche" class="ui-input" required>
        </div>
        <div class="mb-3">
            <label for="type_contrat" class="ui-label">Type de contrat</label>
            <select name="type_contrat" id="type_contrat" class="ui-input">
                <option value="CDI">CDI</option>
                <option value="CDD">CDD</option>
                <option value="Autre">Autre</option>
            </select>
        </div>

        <div class="mb-3">
            <label>Lieu de travail</label>
            <input type="text" name="lieu_travail" class="ui-input" required>
        </div>

        <button type="submit" class="ui-button ui-button-primary">Enregistrer</button>
    </form>
    </div>
    </div>
</div>

@endsection
