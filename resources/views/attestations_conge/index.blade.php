@extends('layouts.apprh')
@section('title', 'Attestations de congé')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Attestations de congé">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'validateur'], true))
            <x-slot:actions>
                <a href="{{ route('attestations_conge.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Créer une attestation
                </a>
            </x-slot:actions>
        @endif
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table :columns="false">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Nom</th>
                            <th>Matricule</th>
                            <th>Période</th>
                            <th>Nombre de jours</th>
                            <th>Année</th>
                            <th>Validation Directeur</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attestations as $attestation)
                        <tr>
                            <td>{{ $attestation->id }}</td>
                            <td>{{ $attestation->user?->nom ?? 'Utilisateur indisponible' }} {{ $attestation->user?->prenom ?? '' }}</td>
                            <td>{{ $attestation->user?->matricule ?? '' }}</td>
                            <td>{{ $attestation->date_debut_periode->format('d/m/Y') }} au {{ $attestation->date_fin_periode->format('d/m/Y') }}</td>
                            <td>{{ $attestation->nombre_jours }}</td>
                            <td>{{ $attestation->annee }}</td>
                            <td>
                                @if($attestation->valide_directeur)
                                    <span class="ui-badge ui-badge-success">Validé</span>
                                @else
                                    <span class="ui-badge ui-badge-warning">En attente</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('attestations_conge.show', $attestation->id) }}" class="ui-button ui-button-secondary ui-button-small">Voir</a>

                                @php
                                    $permission = Auth::user()->permissionrh ?? null;
                                    $currentUserId = Auth::user()->id;
                                @endphp

                                @if(in_array($permission, ['validateur']))
                                    @if(!$attestation->valide_directeur)
                                        <form action="{{ route('attestations_conge.valider', $attestation->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
                                        </form>
                                        <form action="{{ route('attestations_conge.rejeter', $attestation->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="ui-button ui-button-secondary ui-button-small">Rejeter</button>
                                        </form>
                                    @endif
                                @endif

                                @if(in_array($permission, ['rh', 'validateur']) || $attestation->id_user == $currentUserId)
                                    <a href="{{ route('attestations_conge.edit', $attestation->id) }}" class="ui-button ui-button-primary ui-button-small">Modifier</a>
                                @endif

                                @if(in_array($permission, ['rh']) || $attestation->id_user == $currentUserId)
                                    <form action="{{ route('attestations_conge.destroy', $attestation->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette attestation ?')">Supprimer</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-ui.data-table>
        </section>
    </div>
@endsection
