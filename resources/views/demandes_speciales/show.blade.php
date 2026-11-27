@extends('layouts.apprh')

@section('content')
<div class="ui-page">
    <div class="ui-card">
        <div class="ui-pane">
            <h3 class="text-2xl font-bold mb-4">Détail de la Demande Spéciale</h3>

            <p><strong>Objet :</strong> {{ $demande_speciale->objet }}</p>
            <p><strong>Employé :</strong> {{ $demande_speciale->user->nom ?? '' }}</p>
            <p><strong>Status :</strong> {{ ucfirst($demande_speciale->status) }}</p>

            <div class="text-center mt-4">
                <a href="{{ route('demandes_speciales.index') }}" class="ui-button ui-button-secondary">Retour</a>
            </div>
        </div>
    </div>
</div>
@endsection
