@extends('layouts.app')

@section('title', 'Ajouter un courrier')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Ajouter un courrier" :back-href="route('courriers.index')" back-label="Courriers" />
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

            <form class="ui-form-fields" action="{{ route('courriers.store') }}" method="POST" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label for="title" class="ui-label">Titre</label>
                    <input type="text" name="title" id="title" class="ui-input" value="{{ old('title') }}" required>
                </div>
                <div class="mb-3">
                    <label for="content" class="ui-label">Contenu</label>
                    <textarea name="content" id="content" class="ui-input" rows="5" required>{{ old('content') }}</textarea>
                </div>

                <div class="mb-3">
                    <label for="receiver" class="ui-label">Type </label>
<select name="type" class="ui-input">
    <option value="Courrier entrant">Courrier entrant</option>
    <option value="Courrier sortant">Courrier sortant</option>
</select>                </div>
                <div class="mb-3">
                    <label for="attachment" class="ui-label">Pièce jointe</label>
                    <input type="file" name="attachment" id="attachment" class="ui-input">
                </div>
                <button type="submit" class="ui-button ui-button-primary"> <x-ui.icon name="check" class="inline size-4 me-2" />Enregistrer</button>
            </form>
        </div>
    </div>
</div>

@endsection
