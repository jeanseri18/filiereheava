@extends('layouts.apprh')
@section('title', 'Ordres de mission')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Ordres de mission">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'valideur'], true))
            <x-slot:actions>
                <a href="{{ route('ordres.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Nouvel ordre de mission
                </a>
            </x-slot:actions>
        @endif
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table :exports="false" :columns="false">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Lieu de Mission</th>
                            <th>Objet</th>
                            <th>Dates</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($ordres as $ordre)
                            <tr>
                                <td>{{ $ordre->user->nom ?? '' }}</td>
                                <td>{{ $ordre->lieu_mission }}</td>
                                <td>{{ $ordre->objet_mission }}</td>
                                <td>{{ \Carbon\Carbon::parse($ordre->date_depart)->format('d/m/Y') }} - {{ \Carbon\Carbon::parse($ordre->date_retour)->format('d/m/Y') }}</td>
                                <td class="text-center">
                                    <a href="{{ route('ordres.show', $ordre) }}" class="ui-button ui-button-secondary ui-button-small mb-1">Voir</a>

                                    <form action="{{ route('ordres.destroy', $ordre) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small" onclick="return confirm('Confirmer la suppression ?')">Supprimer</button>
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
