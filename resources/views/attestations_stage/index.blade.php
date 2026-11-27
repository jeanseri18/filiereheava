@extends('layouts.apprh')
@section('title', 'Attestations de stage')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Attestations de stage">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'validateur'], true))
            <x-slot:actions>
                <a href="{{ route('attestations_stage.create') }}" class="ui-button ui-button-primary">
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
                            <th>#</th>
                            <th>ID Utilisateur</th>
                            <th>Durée Stage</th>
                            <th>Secteur</th>
                            <th>Dates</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($attestations as $attestation)
                        <tr>
                            <td>{{ $attestation->id }}</td>
                            <td>{{ $attestation->id_user }}</td>
                            <td>{{ $attestation->duree_stage }} jours</td>
                            <td>{{ $attestation->secteur }}</td>
                            <td>{{ $attestation->date_debut->format('d/m/Y') }} -
                                {{ $attestation->date_fin->format('d/m/Y') }}</td>
                            <td> @if($attestation->validation_directeur)
                                <span class="text-brand-800">Validée</span>
                                @else
                                <span class="text-red-700">Non validée</span>
                                @endif
                            </td>
                            <td>
                                <div class="flex gap-2">
                                    <a href="{{ route('attestations_stage.show', $attestation->id) }}"
                                        class="ui-button ui-button-secondary ui-button-small">Voir</a>
                                    @php
                                        $permission = Auth::user()->permissionrh ?? null;
                                        $currentUserId = Auth::user()->id;
                                    @endphp

                                    @if(in_array($permission, ['rh', 'validateur']) || $attestation->id_user == $currentUserId)
                                    <a href="{{ route('attestations_stage.edit', $attestation->id) }}"
                                        class="ui-button ui-button-secondary ui-button-small">Éditer</a>
                                    @endif

                                    @if(in_array($permission, ['validateur']))
                                        @if(!$attestation->validation_directeur)
                                        <form action="{{ route('attestations_stage.validate', $attestation->id) }}"
                                            method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
                                        </form>

                                        <form action="{{ route('attestations_stage.reject', $attestation->id) }}" method="POST" style="display: inline;">
                                            @csrf
                                            <button type="submit" class="ui-button ui-button-danger ui-button-small">Rejeter</button>
                                        </form>
                                        @endif
                                    @endif

                                    @if(in_array($permission, ['rh']) || $attestation->id_user == $currentUserId)
                                    <form action="{{ route('attestations_stage.destroy', $attestation->id) }}"
                                        method="POST" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small">Supprimer</button>
                                    </form>
                                    @endif
                                </div>
                            </td>

                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </x-ui.data-table>
        </section>
    </div>
@endsection
