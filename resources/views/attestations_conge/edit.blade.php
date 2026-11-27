@extends('layouts.apprh')

@section('title', 'Modifier l’attestation de congé')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier l’attestation de congé" :back-href="route('attestations_conge.index')" back-label="Attestations de congé" />
    <div class="ui-grid">
        <div class="md:col-span-12">
        </div>
    </div>

    @if($errors->any())
        <div class="ui-alert ui-alert-danger">
            <ul>
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ui-card">
        <div class="ui-pane">
            <form action="{{ route('attestations_conge.update', $attestation->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="ui-grid">
                    <div class="md:col-span-6">
                        <div class="mb-3">
                            <label for="demande_conge_id" class="ui-label">Demande de Congé <span class="text-red-700">*</span></label>
                            <select class="ui-input" id="demande_conge_id" name="demande_conge_id" required>
                                <option value="">Sélectionner une demande de congé</option>
                                @foreach($demandes as $demande)
                                    <option value="{{ $demande->id }}" {{ $attestation->demande_conge_id == $demande->id ? 'selected' : '' }}>
                                        {{ $demande->user?->nom ?? 'Utilisateur indisponible' }} {{ $demande->user?->prenom ?? '' }} -
                                        Du {{ $demande->date_debut->format('d/m/Y') }} au {{ $demande->date_fin->format('d/m/Y') }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </div>

                    <div class="md:col-span-6">
                        <div class="mb-3">
                            <label for="date_fin_conge" class="ui-label">Date de Fin du Congé <span class="text-red-700">*</span></label>
                            <input type="date" class="ui-input" id="date_fin_conge" name="date_fin_conge" value="{{ $attestation->date_fin_conge->format('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>

                <div class="ui-grid">
                    <div class="md:col-span-6">
                        <div class="mb-3">
                            <label for="date_debut_periode" class="ui-label">Date de Début de la Période Accordée <span class="text-red-700">*</span></label>
                            <input type="date" class="ui-input" id="date_debut_periode" name="date_debut_periode" value="{{ $attestation->date_debut_periode->format('Y-m-d') }}" required>
                        </div>
                    </div>

                    <div class="md:col-span-6">
                        <div class="mb-3">
                            <label for="date_fin_periode" class="ui-label">Date de Fin de la Période Accordée <span class="text-red-700">*</span></label>
                            <input type="date" class="ui-input" id="date_fin_periode" name="date_fin_periode" value="{{ $attestation->date_fin_periode->format('Y-m-d') }}" required>
                        </div>
                    </div>
                </div>

                <div class="ui-grid">
                    <div class="md:col-span-6">
                        <div class="mb-3">
                            <label for="annee" class="ui-label">Année N <span class="text-red-700">*</span></label>
                            <input type="number" class="ui-input" id="annee" name="annee" value="{{ $attestation->annee }}" min="2020" max="2030" required>
                        </div>
                    </div>

                    <div class="md:col-span-6">
                        <div class="mb-3">
                            <label class="ui-label">Statut de Validation</label>
                            <div class="block text-sm text-slate-800">
                                @if($attestation->valide_directeur)
                                    <span class="ui-badge ui-badge-success">Validé le {{ $attestation->date_validation->format('d/m/Y') }}</span>
                                @else
                                    <span class="ui-badge ui-badge-warning">En attente de validation</span>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="flex justify-between">
                    <a href="{{ route('attestations_conge.show', $attestation->id) }}" class="ui-button ui-button-secondary">Retour</a>
                    <button type="submit" class="ui-button ui-button-primary">Mettre à jour</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Information sur la demande de congé associée -->
    <div class="ui-card mt-4">
        <div class="ui-section-head">
            <h5>Informations sur la Demande de Congé Associée</h5>
        </div>
        <div class="ui-pane">
            <div class="ui-grid">
                <div class="md:col-span-6">
                    <p><strong>Employé :</strong> {{ $attestation->demandeConge->user->nom }} {{ $attestation->demandeConge->user->prenom }}</p>
                    <p><strong>Matricule :</strong> {{ $attestation->demandeConge->user->matricule }}</p>
                    <p><strong>Fonction :</strong> {{ $attestation->demandeConge->user->fonction ?? 'Non spécifiée' }}</p>
                </div>
                <div class="md:col-span-6">
                    <p><strong>Période demandée :</strong> Du {{ $attestation->demandeConge->date_debut->format('d/m/Y') }} au {{ $attestation->demandeConge->date_fin->format('d/m/Y') }}</p>
                    <p><strong>Motif :</strong> {{ $attestation->demandeConge->motif }}</p>
                    <p><strong>Statut :</strong>
                        @if($attestation->demandeConge->avis_superieur)
                            <span class="ui-badge ui-badge-success">Approuvé</span>
                        @else
                            <span class="ui-badge ui-badge-warning">En attente</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>


@endsection
