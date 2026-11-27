@extends('layouts.apprh')
@section('title', 'Demandes spéciales')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Demandes spéciales">
        @if (in_array(auth()->user()?->permissionrh, ['demandeur', 'superieur', 'valideur'], true))
            <x-slot:actions>
                <a href="{{ route('demandes_speciales.create') }}" class="ui-button ui-button-primary">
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
                                    <th>Objet</th>
                                    <th>Employé</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($demandes as $demande)
                                <tr>
                                    <td>{{ $demande->objet }}</td>
                                    <td>{{ $demande->user->nom ?? '' }}</td>
                                    <td>{{ ucfirst($demande->status) }}</td>

                                    <td class="text-center">
                <a href="{{ route('demandes_speciales.show', $demande->id) }}" class="ui-button ui-button-secondary ui-button-small mb-1">Voir</a>

                @if($demande->status == 'en attente')
                @php
                                    $permission = Auth::user()->permissionrh ?? null;
                                    @endphp

                @if(in_array($permission, ['valideur','rh']))
                    <form action="{{ route('demandes_speciales.valider', $demande->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="ui-button ui-button-primary ui-button-small mb-1">Valider</button>
                    </form>
            @endif
                    <form action="{{ route('demandes_speciales.annuler', $demande->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('PATCH')
                        <button type="submit" class="ui-button ui-button-secondary ui-button-small mb-1">Annuler</button>
                    </form>
                @endif

                <form action="{{ route('demandes_speciales.destroy', $demande->id) }}" method="POST" style="display:inline;">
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
