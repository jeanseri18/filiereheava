@extends('layouts.apprh')

@section('title', 'Créer un ordre de mission')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Créer un ordre de mission" :back-href="route('ordres.index')" back-label="Ordres de mission" />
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

            <form class="ui-form-fields" action="{{ route('ordres.store') }}" method="POST">
                @csrf
                <div class="ui-field mb-3">
                    <label for="user_id">Employé</label>
                    <select name="user_id" id="user_id" class="ui-input" required>
                        <option value="">Sélectionner un employé</option>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}">{{ $user->nom }} - {{ $user->fonction }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- <div class="ui-field mb-3">
                    <label for="emploi_occupe">Emploi occupé</label>
                    <input type="text" name="emploi_occupe" id="emploi_occupe" class="ui-input" required>
                </div> -->

                <div class="ui-field mb-3">
                    <label for="lieu_mission">Lieu de mission</label>
                    <input type="text" name="lieu_mission" id="lieu_mission" class="ui-input" required>
                </div>

                <div class="ui-field mb-3">
                    <label for="objet_mission">Objet de la mission</label>
                    <textarea name="objet_mission" id="objet_mission" class="ui-input" rows="3" required></textarea>
                </div>

                <div class="ui-field mb-3">
                    <label for="moyen_transport">Moyen de transport</label>
                    <input type="text" name="moyen_transport" id="moyen_transport" class="ui-input" required>
                </div>

                <div class="ui-field mb-3">
                    <label for="date_depart">Date de départ</label>
                    <input type="date" name="date_depart" id="date_depart" class="ui-input" required>
                </div>

                <div class="ui-field mb-3">
                    <label for="date_retour">Date de retour</label>
                    <input type="date" name="date_retour" id="date_retour" class="ui-input" required>
                </div>

                <div class="ui-field mb-3">
                    <label for="lieu_creation">Lieu de création</label>
                    <input type="text" name="lieu_creation" id="lieu_creation" class="ui-input" required>
                </div>

                <div class="ui-field mb-3">
                    <label for="date_creation">Date de création</label>
                    <input type="date" name="date_creation" id="date_creation" class="ui-input" required>
                </div>

                <button type="submit" class="ui-button ui-button-primary">Créer l'Ordre de Mission</button>
            </form>
        </div>
    </div>
</div>
@endsection
