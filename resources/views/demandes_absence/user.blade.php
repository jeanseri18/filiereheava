@extends('layouts.apprh')
@section('title', 'Mes demandes d’absence')

@section('content')
    @php($permission = auth()->user()?->permissionrh)
    <div class="ui-page">
        <x-ui.page-heading title="Mes demandes d’absence">
            <x-slot:actions>
                <a href="{{ route('demandes_absence.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Nouvelle demande
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table>
                    <table class="ui-table">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Matricule</th>
                                <th>Poste</th>
                                <th>Jours</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($demandes as $demande)
                            <tr>
                                <td>{{ $demande->id }}</td>
                                <td>{{ $demande->user?->matricule ?? '' }}</td>
                                <td>{{ $demande->user?->fonction ?? '' }}</td>
                                <td>{{ $demande->nombre_jours }}</td>
                                <td>
                                    @if($demande->validation_superieur)
                                        <span class="text-brand-800">Validée</span>
                                    @else
                                        <span class="text-red-700">Non validée</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('demandes_absence.show', $demande->id) }}" class="ui-button ui-button-secondary ui-button-small">Voir</a>
                                    <a href="{{ route('demandes_absence.edit', $demande->id) }}" class="ui-button ui-button-secondary ui-button-small">Modifier</a>
                                    <form action="{{ route('demandes_absence.destroy', $demande->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small">Supprimer</button>
                                    </form>
                                    @if(in_array($permission, ['rh', 'superieur','valideur']))
                                    <form action="{{ route('demandes_absence.validate', $demande->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="ui-button ui-button-primary ui-button-small">Valider</button>
                </form>

                <form action="{{ route('demandes_absence.reject', $demande->id) }}" method="POST" style="display:inline;">
                    @csrf
                    <button type="submit" class="ui-button ui-button-danger ui-button-small">Rejeter</button>
                </form>@endif
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
            </x-ui.data-table>
        </section>
    </div>
@endsection
