@extends('layouts.apprh')

@section('title', 'Nouvelle demande spéciale')

@section('content')
<div class="ui-form-page max-w-2xl">
    <x-ui.page-heading title="Nouvelle demande spéciale" :back-href="route('demandes_speciales.index')" back-label="Demandes spéciales" />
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

            <form class="ui-form-stack" action="{{ route('demandes_speciales.store') }}" method="POST">
                @csrf

                <div class="ui-field mb-3">
                    <label for="objet">Objet de la demande</label>
                    <textarea name="objet" id="objet" class="ui-input" rows="4" required></textarea>
                </div>

                <button type="submit" class="ui-button ui-button-primary">Envoyer la Demande</button>
            </form>
        </div>
    </div>
</div>

@endsection
