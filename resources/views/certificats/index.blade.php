@extends('layouts.apprh')
@section('title', 'Certificats de travail')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Certificats de travail">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'validateur'], true))
            <x-slot:actions>
                <a href="{{ route('certificats.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Créer un certificat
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
                        <th>Utilisateur</th>
                        <th>Numéro CNPS</th>
                        <th>Date de début</th>
                        <th>Date de fin</th>
                        <th>Type de contrat</th>
                        <th>Poste</th>
                        <th>Validation Directeur</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($certificats as $certificat)
                        <tr>
                            <td>{{ $certificat->user?->nom ?? 'Utilisateur indisponible' }}</td>
                            <td>{{ $certificat->user?->numcnps ?? '' }}</td>
                            <td>{{ $certificat->date_debut->format('d/m/Y') }}</td>
                            <td>{{ $certificat->date_fin->format('d/m/Y') }}</td>
                            <td>{{ $certificat->type_contrat }}</td>
                            <td>{{ $certificat->user?->fonction ?? '' }}</td>
                            <td>
                                @if($certificat->validation_directeur)
                                    <span class="text-brand-800">Validé</span>
                                @else
                                    <span class="text-red-700">Non validé</span>
                                @endif
                            </td>
                            <td>
                                <a href="{{ route('certificats.show', $certificat->id) }}" class="ui-button ui-button-secondary ui-button-small">Afficher</a>
                                @php
                                    $permission = Auth::user()->permissionrh ?? null;
                                    $currentUserId = Auth::user()->id;
                                @endphp

                                @if(in_array($permission, ['rh', 'validateur']) || $certificat->id_user == $currentUserId)
                                <a href="{{ route('certificats.edit', $certificat->id) }}" class="ui-button ui-button-secondary ui-button-small">Modifier</a>
                                @endif

                                @if(in_array($permission, ['validateur']))
                                    @if(!$certificat->validation_directeur)
                                        <form action="{{ route('certificats.valider', $certificat->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
                                        </form>

                                        <form action="{{ route('certificats.rejeter', $certificat->id) }}" method="POST" style="display:inline;">
                                            @csrf
                                            <button type="submit" class="ui-button ui-button-danger ui-button-small">Rejeter</button>
                                        </form>
                                    @endif
                                @endif

                                @if(in_array($permission, ['rh']) || $certificat->id_user == $currentUserId)
                                <form action="{{ route('certificats.destroy', $certificat->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="ui-button ui-button-danger ui-button-small" onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce certificat ?')">Supprimer</button>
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
