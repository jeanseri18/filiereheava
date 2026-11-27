@extends('layouts.app')
@section('title', 'Créer un groupe')

@section('content')
    <div class="ui-form-page max-w-2xl">
        <x-ui.page-heading title="Créer un groupe" :back-href="route('share_groups.index')" back-label="Groupes de partage" />
        <x-ui.feedback />
        <form class="ui-card ui-pane" action="{{ route('share_groups.store') }}" method="POST">
            @csrf
            <div>
                <label for="nom" class="ui-label">Nom du groupe</label>
                <input type="text" name="nom" id="nom" class="ui-input" value="{{ old('nom') }}" maxlength="255" required>
            </div>
            <div class="ui-form-actions">
                <a href="{{ route('share_groups.index') }}" class="ui-button ui-button-secondary">Annuler</a>
                <button type="submit" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Créer le groupe
                </button>
            </div>
        </form>
    </div>
@endsection
