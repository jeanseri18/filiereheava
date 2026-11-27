@extends('layouts.apprh')

@section('title', 'Modifier le certificat de travail')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier le certificat de travail" :back-href="route('certificats.index')" back-label="Certificats de travail" />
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
    <form class="ui-form-fields" action="{{ route('certificats.update', $certificat->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="id_user" class="ui-label">Utilisateur</label>
            <select name="id_user" id="id_user" class="ui-input">
                @foreach ($users as $user)
                    <option value="{{ $user->id }}" {{ $certificat->id_user == $user->id ? 'selected' : '' }}>{{ $user->nom }}</option>
                @endforeach
            </select>
        </div>


        <div class="mb-3">
            <label for="date_debut" class="ui-label">Date de début</label>
            <input type="date" name="date_debut" id="date_debut" class="ui-input" value="{{ $certificat->date_debut }}" required>
        </div>

        <div class="mb-3">
            <label for="date_fin" class="ui-label">Date de fin</label>
            <input type="date" name="date_fin" id="date_fin" class="ui-input" value="{{ $certificat->date_fin }}" required>
        </div>

        <div class="mb-3">
            <label for="type_contrat" class="ui-label">Type de contrat</label>
            <select name="type_contrat" id="type_contrat" class="ui-input">
                <option value="CDI" {{ $certificat->type_contrat == 'CDI' ? 'selected' : '' }}>CDI</option>
                <option value="CDD" {{ $certificat->type_contrat == 'CDD' ? 'selected' : '' }}>CDD</option>
                <option value="Autre" {{ $certificat->type_contrat == 'Autre' ? 'selected' : '' }}>Autre</option>
            </select>
        </div>


        <button type="submit" class="ui-button ui-button-primary">Mettre à jour</button>
    </form>
    </div>
    </div>
</div>

@endsection
