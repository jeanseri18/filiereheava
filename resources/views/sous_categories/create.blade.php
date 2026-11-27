@extends('layouts.apprh')

@section('title', 'Ajouter une sous-catégorie')

@section('content')
<div class="ui-form-page max-w-2xl">
    <x-ui.page-heading title="Ajouter une sous-catégorie" :back-href="route('sous-categories.index')" back-label="Sous-catégories" />
    <div class="ui-card">
        <div class="ui-pane">

    @if ($errors->any())
        <div class="ui-alert ui-alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="ui-form-stack" action="{{ route('sous-categories.store') }}" method="POST">
        @csrf

        <div class="ui-field">
            <label for="nom"><strong>Nom de la Sous-Catégorie :</strong></label>
            <input type="text" name="nom" id="nom" class="ui-input" placeholder="Entrez le nom de la sous-catégorie" required>
        </div>

        <div class="ui-field">
            <label for="categorie_id"><strong>Catégorie :</strong></label>
            <select name="categorie_id" id="categorie_id" class="ui-input" required>
                <option value="">-- Sélectionner une Catégorie --</option>
                @foreach($categories as $categorie)
                    <option value="{{ $categorie->id }}">{{ $categorie->nom }}</option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="ui-button ui-button-primary mt-3">Ajouter</button>
        <a href="{{ route('sous-categories.index') }}" class="ui-button ui-button-secondary mt-3">Retour</a>
    </form>
    </div>
    </div>
</div>

@endsection
