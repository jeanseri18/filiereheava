@extends('layouts.apprh')

@section('title', 'Modifier le document RH')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier le document RH" :back-href="route('document_rh.index')" back-label="Documents du personnel" />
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

            <form class="ui-form-fields" action="{{ route('document_rh.update', $document->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="ui-field">
                    <label for="categorie">Catégorie</label>
                    <select name="categorie_id" id="categorie" class="ui-input">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach($categories as $categorie)
                            <option value="{{ $categorie->id }}" {{ $document->famille == $categorie->id ? 'selected' : '' }}>{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ui-field">
                    <label for="sous_categorie">Sous-catégorie</label>
                    <select name="sous_categorie_id" id="sous_categorie" class="ui-input mt-2">
                        <option value="">Sélectionner une sous-catégorie</option>
                        @foreach($sousCategories as $sous)
                            <option value="{{ $sous->id }}" {{ $document->sous_famille == $sous->id ? 'selected' : '' }}>{{ $sous->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="ui-field">
                    <label for="nom_document">Nom du Document</label>
                    <input type="text" name="nom_document" value="{{ $document->nom_document }}" class="ui-input" required>
                </div>

                <div class="ui-field">
                    <label for="file_url">Fichier (laisser vide pour conserver l'actuel)</label>
                    <input type="file" name="file_url" id="file_url" class="ui-input">
                    @if($document->file_url)
                        <a href="{{ asset('storage/' . $document->file_url) }}" class="ui-button ui-button-secondary mt-2" target="_blank">Voir le fichier actuel</a>
                    @endif
                </div>

                <div class="ui-field">
                    <label for="user_id">Utilisateur</label>
                    <select name="user_id" class="ui-input" required>
                        @foreach($users as $user)
                            <option value="{{ $user->id }}" {{ $document->user_id == $user->id ? 'selected' : '' }}>{{ $user->nom }}</option>
                        @endforeach
                    </select>
                </div>

                <button type="submit" class="ui-button ui-button-primary mt-3">Mettre à jour</button>
            </form>
        </div>
    </div>
</div>
@endsection
