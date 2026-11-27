@extends('layouts.apprh')

@section('title', 'Modifier l’attestation de travail')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier l’attestation de travail" :back-href="route('attestations_travail.index')" back-label="Attestations de travail" />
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
    <form class="ui-form-stack" action="{{ route('attestations_travail.update', $attestation->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Date d'embauche</label>
            <input type="date" name="date_embauche" class="ui-input" value="{{ $attestation->date_embauche }}" required>
        </div>
        <div class="mb-3">
            <label for="type_contrat" class="ui-label">Type de contrat</label>
            <select name="type_contrat" id="type_contrat" class="ui-input">
                <option value="CDI" {{ $attestation->type_contrat == 'CDI' ? 'selected' : '' }}>CDI</option>
                <option value="CDD" {{ $attestation->type_contrat == 'CDD' ? 'selected' : '' }}>CDD</option>
                <option value="Autre" {{ $attestation->type_contrat == 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>


        <div class="mb-3">
            <label>Lieu de travail</label>
            <input type="text" name="lieu_travail" class="ui-input" value="{{ $attestation->lieu_travail }}" required>
        </div><br>
        <button type="submit" class="ui-button ui-button-primary">Modifier</button>
    </form>
    </div>
    </div>
</div>

@endsection
