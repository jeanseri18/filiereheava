@extends('layouts.apprh')

@section('title', 'Ajouter une catégorie')

@section('content')
<div class="ui-form-page max-w-2xl">
    <x-ui.page-heading title="Ajouter une catégorie" :back-href="route('categories.index')" back-label="Catégories" />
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

    <form class="ui-form-stack" action="{{ route('categories.store') }}" method="POST">
        @csrf

        <div class="ui-field">
            <label for="nom"><strong>Nom de la Catégorie :</strong></label>
            <input type="text" name="nom" id="nom" class="ui-input" placeholder="Entrez le nom de la catégorie" required>
        </div>

        <button type="submit" class="ui-button ui-button-primary mt-3">Ajouter</button>
        <a href="{{ route('categories.index') }}" class="ui-button ui-button-secondary mt-3">Retour</a>

    </div>
</div>

@endsection
