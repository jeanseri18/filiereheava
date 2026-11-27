@extends('layouts.apprh')

@section('title', 'Nouvelle demande d’absence')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Nouvelle demande d’absence" :back-href="route('demandes_absence.index')" back-label="Demandes d’absence" />
    <div class="ui-card">
        <div class="ui-pane">
    @if($errors->any())
                <div class="ui-alert ui-alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
    <form class="ui-form-fields" action="{{ route('demandes_absence.store') }}" method="POST">
        @csrf


        <div class="mb-3">
            <label for="nombre_jours" class="ui-label">Nombre de Jours</label>
            <input type="number" class="ui-input" name="nombre_jours" id="nombre_jours" required>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="ui-label">Date de Début</label>
            <input type="date" class="ui-input" name="date_debut" id="date_debut" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="ui-label">Date de Fin</label>
            <input type="date" class="ui-input" name="date_fin" id="date_fin" required>
        </div>

        <div class="mb-3">
            <label for="objet_demande" class="ui-label">Objet de la Demande</label>
            <textarea class="ui-input" name="objet_demande" id="objet_demande" rows="3" required></textarea>
        </div>

        <div class="mb-3">
            <label for="id_superieur" class="ui-label">Supérieur Hiérarchique</label>
            <select class="ui-input" name="id_superieur" id="id_superieur">
                <option value="">Choisir un supérieur</option>
                @foreach($superieurs as $superieur)
                    <option value="{{ $superieur->id }}">{{ $superieur->nom }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="ui-button ui-button-primary">Soumettre</button>
    </form>

    <a href="{{ route('demandes_absence.index') }}" class="ui-button ui-button-secondary mt-3">Retour à la liste</a>
    </div>
    </div>
</div>

@endsection
