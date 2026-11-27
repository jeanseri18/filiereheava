@extends('layouts.apprh')

@section('title', 'Modifier la catégorie')

@section('content')
<div class="ui-form-page max-w-2xl">
    <x-ui.page-heading title="Modifier la catégorie" :back-href="route('categories.index')" back-label="Catégories" />

    @if ($errors->any())
        <div class="ui-alert ui-alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form class="ui-form-stack" action="{{ route('categories.update', $categorie->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="nom" class="ui-label">Nom de la catégorie</label>
            <input type="text" class="ui-input" id="nom" name="nom" value="{{ old('nom', $categorie->nom) }}" required>
        </div>

        <button type="submit" class="ui-button ui-button-primary">Mettre à jour</button>
        <a href="{{ route('categories.index') }}" class="ui-button ui-button-secondary">Annuler</a>
    </form>
</div>
@endsection
