@extends('layouts.apprh')
@section('title', 'Créer une attestation de congé')

@section('content')
    <div class="ui-form-page max-w-3xl">
        <x-ui.page-heading title="Créer une attestation de congé" :back-href="route('attestations_conge.index')" back-label="Attestations de congé" />
        <x-ui.feedback />
        <form method="POST" action="{{ route('attestations_conge.store') }}" class="ui-card space-y-5 p-5 sm:p-7">
            @csrf
            <div>
                <label for="demande_conge_id" class="ui-label">Demande de congé validée</label>
                <select id="demande_conge_id" name="demande_conge_id" class="ui-input" required>
                    <option value="">Sélectionner une demande</option>
                    @foreach ($demandes as $demande)
                        <option value="{{ $demande->id }}" @selected((string) old('demande_conge_id') === (string) $demande->id)>
                            {{ $demande->user->nom }} · {{ $demande->date_debut }} au {{ $demande->date_fin }}
                        </option>
                    @endforeach
                </select>
                <p class="mt-2 text-sm text-slate-600">
                    {{ $demandes->isEmpty() ? 'Aucune demande validée disponible.' : 'La demande sélectionnée fournit les dates et le nombre de jours.' }}
                </p>
            </div>
            <div class="ui-form-actions">
                <a href="{{ route('attestations_conge.index') }}" class="ui-button ui-button-secondary">Annuler</a>
                <button type="submit" class="ui-button ui-button-primary" @disabled($demandes->isEmpty())>Créer l’attestation</button>
            </div>
        </form>
    </div>
@endsection
