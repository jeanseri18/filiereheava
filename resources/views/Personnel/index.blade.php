@extends('layouts.apprh')
@section('title', 'Personnel')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Personnel" description="Consultez les dossiers et les informations des employés.">
            <x-slot:actions>
                <a href="{{ route('personnel.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un employé
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table>
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Employé</th>
                            <th>Matricule</th>
                            <th>Fonction</th>
                            <th>Service</th>
                            <th>Rôle</th>
                            <th>Statut</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($users as $user)
                            <tr>
                                <td>
                                    <div class="flex min-w-46 items-center gap-3">
                                        <x-ui.avatar :name="$user->nom" :src="$user->profilePhotoUrl()" />
                                        <div class="min-w-0">
                                            <a href="{{ route('personnel.show', $user->id) }}" class="block wrap-break-word font-semibold text-ink hover:text-brand-800 hover:underline">{{ $user->nom }}</a>
                                            <p class="mt-0.5 wrap-break-word text-xs text-muted">{{ $user->email }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="tabular-nums">{{ $user->matricule ?: '—' }}</td>
                                <td>{{ $user->fonction ?: '—' }}</td>
                                <td>{{ $user->service?->nom ?? '—' }}</td>
                                <td>{{ ucfirst($user->role) }}</td>
                                <td>
                                    <span class="ui-badge {{ $user->status === 'actif' ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                                        {{ $user->status === 'actif' ? 'Actif' : 'Inactif' }}
                                    </span>
                                </td>
                                <td>
                                    <div class="flex min-w-40 flex-wrap items-center gap-1.5">
                                        <a href="{{ route('personnel.show', $user->id) }}" class="ui-button ui-button-secondary ui-button-small">Détails</a>
                                        <a href="{{ route('personnel.edit', $user->id) }}" class="ui-button ui-button-secondary ui-button-small" aria-label="Modifier {{ $user->nom }}" title="Modifier">
                                            <x-ui.icon name="edit" class="size-4" />
                                        </a>
                                        <form action="{{ route('personnel.destroy', $user->id) }}" method="POST" onsubmit="return confirm('Supprimer cet employé ?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ui-button ui-button-danger ui-button-small" aria-label="Supprimer {{ $user->nom }}" title="Supprimer">
                                                <x-ui.icon name="trash" class="size-4" />
                                            </button>
                                        </form>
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
