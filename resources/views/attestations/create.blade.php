@extends('layouts.apprh')

@section('title', 'Créer une attestation de reprise')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Créer une attestation de reprise" :back-href="route('attestations.index')" back-label="Attestations de reprise" />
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
        <form class="ui-form-stack" action="{{ route('attestations.store') }}" method="POST">
    @csrf
    <div class="ui-field">
        <label for="user_id">Employé</label>
        <select name="user_id" id="user_id" class="ui-input" onchange="updateUserInfo()">
            <option value="">Sélectionner un utilisateur</option>
            @foreach($users as $user)
                <option value="{{ $user->id }}"
                        data-poste="{{ $user->poste }}"
                        data-service="{{ $user->service->name }}">
                    {{ $user->nom }} - {{ $user->fonction }} - {{ $user->service->name }}
                </option>
            @endforeach
        </select>
    </div>


    <div class="ui-field">
        <label for="date_reprise">Date de reprise</label>
        <input type="date" name="date_reprise" id="date_reprise" class="ui-input" required>
    </div>

    <div class="ui-field">
        <label for="lieu">Lieu</label>
        <input type="text" name="lieu" id="lieu" class="ui-input" required>
    </div>

    <button type="submit" class="ui-button ui-button-primary">Créer l'attestation</button>
</form>


    </div>

@endsection
