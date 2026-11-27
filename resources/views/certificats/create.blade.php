@extends('layouts.apprh')

@section('title', 'Créer un certificat de travail')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Créer un certificat de travail" :back-href="route('certificats.index')" back-label="Certificats de travail" />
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
    <form class="ui-form-fields" action="{{ route('certificats.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="id_user" class="ui-label">Utilisateur</label>
            <select name="id_user" id="id_user" class="ui-input">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}">{{ $user->nom }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="ui-label">Date de début</label>
            <input type="date" name="date_debut" id="date_debut" class="ui-input" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="ui-label">Date de fin</label>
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


        <button type="submit" class="ui-button ui-button-primary">Enregistrer</button>
    </form>
    </div>
    </div>
</div>

@endsection
