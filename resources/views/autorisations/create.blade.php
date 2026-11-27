@extends('layouts.apprh')

@section('title', 'Créer une autorisation')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Créer une autorisation" :back-href="route('autorisations.index')" back-label="Autorisations d’absence" />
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
        <form class="ui-form-fields" action="{{ route('autorisations.store') }}" method="POST">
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
                <input type="date" name="date_debut" id="date_debut" class="ui-input">
            </div>

            <div class="mb-3">
                <label for="date_fin" class="ui-label">Date de fin</label>
                <input type="date" name="date_fin" id="date_fin" class="ui-input">
            </div>

            <div class="mb-3">
                <label for="nombre_jours" class="ui-label">Nombre de jours</label>
                <input type="number" name="nombre_jours" id="nombre_jours" class="ui-input">
            </div>

            <div class="mb-3">
                <label for="raison" class="ui-label">Raison</label>
                <textarea name="raison" id="raison" class="ui-input"></textarea>
            </div>

            <button type="submit" class="ui-button ui-button-primary">Enregistrer</button>
        </form>
        </div>
    </div>
</div>

@endsection
