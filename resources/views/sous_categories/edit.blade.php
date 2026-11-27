@extends('layouts.apprh')

@section('title', 'Modifier la sous-catégorie')

@section('content')
<div class="ui-form-page max-w-2xl">
    <x-ui.page-heading title="Modifier la sous-catégorie" :back-href="route('sous-categories.index')" back-label="Sous-catégories" />

    @if ($errors->any())
        <div class="ui-alert ui-alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="ui-form-stack" action="{{ route('sous-categories.update', $sousCategorie->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="ui-label">Nom de la sous-catégorie</label>
            <input type="text" class="ui-input" id="nom" name="nom" value="{{ old('nom', $sousCategorie->nom) }}" required>
        </div>

        <div class="mb-3">
            <label for="categorie_id" class="ui-label">Catégorie</label>
            <select class="ui-input" id="categorie_id" name="categorie_id" required>
                @foreach ($categories as $categorie)
                    <option value="{{ $categorie->id }}" {{ $sousCategorie->categorie_id == $categorie->id ? 'selected' : '' }}>
                        {{ $categorie->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="ui-button ui-button-primary">Mettre à jour</button>
        <a href="{{ route('sous-categories.index') }}" class="ui-button ui-button-secondary">Annuler</a>
    </form>
</div>
@endsection
