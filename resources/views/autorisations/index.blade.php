@extends('layouts.apprh')
@section('title', 'Autorisations d’absence')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Autorisations d’absence">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'validateur'], true))
            <x-slot:actions>
                <a href="{{ route('autorisations.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Nouvelle autorisation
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
                        <th>Nom et prenom</th>
                        <th>Fonction</th>
                        <th>Matricule</th>

                        <th>Date de début</th>
                        <th>Date de fin</th>
                        <th>Nombre de jours</th>
                        <th>Raison</th>
                        <!-- <th>Validation Directeur</th> -->
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($autorisations as $autorisation)
                    <tr>
                    <td>{{ $autorisation->user?->nom ?? 'Utilisateur indisponible' }}</td> <!-- Affiche le nom de l'utilisateur -->
                    <td>{{ $autorisation->user?->fonction ?? '' }}</td> <!-- Affiche le nom de l'utilisateur -->

                        <td>{{ $autorisation->user?->matricule ?? '' }}</td>
                        <td>{{ $autorisation->date_debut->format('d/m/Y') }}</td>
                        <td>{{ $autorisation->date_fin->format('d/m/Y') }}</td>
                        <td>{{ $autorisation->nombre_jours }}</td>
                        <td>{{ $autorisation->raison }}</td>
                        <td>
                            @if($autorisation->validation_directeur)
                            <span class="text-brand-800">Validée</span>
                            @else
                            <span class="text-red-700">Non validée</span>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('autorisations.show', $autorisation->id) }}"
                                class="ui-button ui-button-secondary ui-button-small">Afficher</a>
                            @php
                                $permission = Auth::user()->permissionrh ?? null;
                                $currentUserId = Auth::user()->id;
                            @endphp

                            @if(in_array($permission, ['rh', 'validateur']) || $autorisation->id_user == $currentUserId)
                            <a href="{{ route('autorisations.edit', $autorisation->id) }}"
                                class="ui-button ui-button-secondary ui-button-small">Modifier</a>
                            @endif

                            @if(in_array($permission, ['validateur']))
                                @if(!$autorisation->validation_directeur)
                                <form action="{{ route('autorisations.valider', $autorisation->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
                                </form>

                                <form action="{{ route('autorisations.rejeter', $autorisation->id) }}" method="POST"
                                    style="display:inline;">
                                    @csrf
                                    <button type="submit" class="ui-button ui-button-danger ui-button-small">Rejeter</button>
                                </form>
                                @endif
                            @endif

                            @if(in_array($permission, ['rh']) || $autorisation->id_user == $currentUserId)
                            <form action="{{ route('autorisations.destroy', $autorisation->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ui-button ui-button-danger ui-button-small"
                                    onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette autorisation ?')">Supprimer</button>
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
