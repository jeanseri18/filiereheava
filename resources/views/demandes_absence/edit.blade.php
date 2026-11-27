@extends('layouts.apprh')

@section('title', 'Modifier la demande d’absence')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier la demande d’absence" :back-href="route('demandes_absence.index')" back-label="Demandes d’absence" />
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
    <form class="ui-form-fields" action="{{ route('demandes_absence.update', $demande->id) }}" method="POST">
        @csrf
        @method('PUT')


        <div class="mb-3">
            <label for="nombre_jours" class="ui-label">Nombre de Jours</label>
            <input type="number" class="ui-input" name="nombre_jours" id="nombre_jours" value="{{ $demande->nombre_jours }}" required>
        </div>

        <div class="mb-3">
            <label for="date_debut" class="ui-label">Date de Début</label>
            <input type="date" class="ui-input" name="date_debut" id="date_debut" value="{{ $demande->date_debut }}" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="ui-label">Date de Fin</label>
            <input type="date" class="ui-input" name="date_fin" id="date_fin" value="{{ $demande->date_fin }}" required>
        </div>

        <div class="mb-3">
            <label for="objet_demande" class="ui-label">Objet de la Demande</label>
            <textarea class="ui-input" name="objet_demande" id="objet_demande" rows="3" required>{{ $demande->objet_demande }}</textarea>
        </div>

        <button type="submit" class="ui-button ui-button-primary">Mettre à jour</button>
    </form>

    <a href="{{ route('demandes_absence.index') }}" class="ui-button ui-button-secondary mt-3">Retour à la liste</a>
    </div>
    </div>
</div>

@endsection
