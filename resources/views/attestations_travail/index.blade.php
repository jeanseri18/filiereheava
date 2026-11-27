@extends('layouts.apprh')
@section('title', 'Attestations de travail')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Attestations de travail">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'validateur'], true))
            <x-slot:actions>
                <a href="{{ route('attestations_travail.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Créer une attestation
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
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Matricule</th>
                        <th>Poste</th>
                        <th>Lieu</th>
                        <th>Validation</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($attestations as $attestation)
                    <tr>
                        <td>{{ $attestation->id }}</td>
                        <td>{{ $attestation->user?->nom ?? 'Utilisateur indisponible' }}</td>
                        <td>{{ $attestation->user?->matricule ?? '' }}</td>
                        <td>{{ $attestation->user?->fonction ?? '' }}</td>
                        <td>{{ $attestation->lieu_travail }}</td>
                        <td>
                            @if($attestation->date_validation)
                                <span class="text-brand-800">Validée</span>
                            @else
                                <span class="text-red-700">Non validée</span>
                            @endif
                        </td>
                        <td><div class="flex flex-wrap items-center gap-x-2 gap-y-1">
                            <a href="{{ route('attestations_travail.show', $attestation->id) }}" class="ui-button ui-button-secondary ui-button-small">Voir</a>
                            @php
                                $permission = Auth::user()->permissionrh ?? null;
                                $currentUserId = Auth::user()->id;
                            @endphp

                            @if(in_array($permission, ['rh', 'validateur']) || $attestation->id_user == $currentUserId)
                            <a href="{{ route('attestations_travail.edit', $attestation->id) }}" class="ui-button ui-button-secondary ui-button-small">Éditer</a>
                            @endif

                            @if(in_array($permission, ['validateur']))
                                @if(!$attestation->date_validation)
                                    <form action="{{ route('attestations_travail.validate', $attestation->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
                                    </form>
                                    <form action="{{ route('attestations_travail.reject', $attestation->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small">Rejeter</button>
                                    </form>
                                @endif
                            @endif

                            @if(in_array($permission, ['rh']) || $attestation->id_user == $currentUserId)
                            <form action="{{ route('attestations_travail.destroy', $attestation->id) }}" method="POST" class="inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ui-button ui-button-danger ui-button-small">Supprimer</button>
                            </form>
                            @endif
                        </div></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
                </x-ui.data-table>
        </section>
    </div>
@endsection
