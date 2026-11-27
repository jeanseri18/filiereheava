@extends('layouts.apprh')
@section('title', 'Demandes de congé')

@section('content')
    @php($permission = auth()->user()?->permissionrh)
    <div class="ui-page">
        <x-ui.page-heading title="Demandes de congé">
        @if (in_array(auth()->user()?->permissionrh, ['demandeur', 'superieur', 'valideur'], true))
            <x-slot:actions>
                <a href="{{ route('demandes.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Nouvelle demande
                </a>
            </x-slot:actions>
        @endif
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
                    <x-ui.data-table>
                        <table class="ui-table">
                            <thead>
                        <tr>
                            <th>Nom</th>
                            <th>Matricule</th>
                            <th>Fonction</th>
                            <th>Date début</th>
                            <th>Date fin</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($demandes as $demande)
                            <tr>
                                <td>{{ $demande->user?->matricule ?? '' }}</td>
                               <td> {{ $demande->user?->nom ?? 'Utilisateur indisponible' }}</td>
                                <td>{{ $demande->user?->fonction ?? '' }}</td>
                                <td>{{ $demande->date_debut }}</td>
                                <td>{{ $demande->date_fin }}</td>
                                <td>
                                @if($demande->avis_superieur)
                                    <span class="text-brand-800">Validée</span>
                                @else
                                    <span class="text-red-700">Non validée</span>
                                @endif
                            </td>
                                <td>
                                    <!-- <a href="{{ route('demandes.show', $demande) }}" class="ui-button ui-button-secondary ui-button-small">Voir</a> -->
                                    <a href="{{ route('demandes.pdf', $demande) }}" class="ui-button ui-button-secondary ui-button-small" target="_blank">voir</a>
                                    <a href="{{ route('demandes.edit', $demande) }}" class="ui-button ui-button-secondary ui-button-small">Modifier</a>
                                    @if(in_array($permission, ['rh', 'superieur','valideur']))
                                    @if($demande->avis_superieur)

                                    <a href="{{ route('demandes.showvalidedoc', $demande) }}" class="ui-button ui-button-secondary ui-button-small">    imprimer l'autorisation</a>

                                    @else
                                    <form action="{{ route('demandes.validate', $demande->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
            </form>

            <form action="{{ route('demandes.reject', $demande->id) }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="ui-button ui-button-danger ui-button-small">Rejeter</button>
            </form>
            @endif
            @endif
                                    <form action="{{ route('demandes.destroy', $demande) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small">Supprimer</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                    </x-ui.data-table>
        </section>
    </div>
@endsection
