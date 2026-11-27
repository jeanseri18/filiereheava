@extends('layouts.apprh')
@section('title', 'Attestations de reprise')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Attestations de reprise">
        @if (in_array(auth()->user()?->permissionrh, ['rh', 'valideur'], true))
            <x-slot:actions>
                <a href="{{ route('attestations.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Nouvelle attestation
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
                            <th>Poste</th>
                            <th>Service</th>
                            <th>Date de reprise</th>
                            <th>Lieu</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($attestations as $attestation)
                            <tr>
                                <td>{{ $attestation->nom }}</td>
                                <td>{{ $attestation->poste }}</td>
                                <td>{{ $attestation->user->service->nom ?? $attestation->service }}</td>
                                <td>{{ \Carbon\Carbon::parse($attestation->date_reprise)->format('d/m/Y') }}</td>
                                <td>{{ $attestation->lieu }}</td>
                                <td class="text-center">
                                    <a href="{{ route('attestations.show', $attestation) }}" class="ui-button ui-button-secondary ui-button-small mb-1">Voir</a>

                                    <form action="{{ route('attestations.destroy', $attestation) }}" method="POST" style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ui-button ui-button-danger ui-button-small" onclick="return confirm('Tu es sûr de vouloir supprimer ?')">Supprimer</button>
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
