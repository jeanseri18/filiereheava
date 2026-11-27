@extends('layouts.app')
@section('title', 'Utilisateurs')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Utilisateurs">
            <x-slot:actions>
                <a href="{{ route('users.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un utilisateur
                </a>
            </x-slot:actions>
        </x-ui.page-heading>
        <x-ui.feedback />

        <section class="ui-card" aria-labelledby="user-directory">
            <div class="ui-section-head flex items-center gap-3">
                <span class="ui-icon-box size-9"><x-ui.icon name="users" class="size-4" /></span>
                <h2 id="user-directory" class="text-base">Répertoire des utilisateurs</h2>
            </div>
            <div class="p-3.5 sm:p-5">
                <x-ui.data-table>
                    <table class="ui-table min-w-[65rem]">
                        <thead>
                            <tr>
                                <th scope="col">Nom</th>
                                <th scope="col">E-mail</th>
                                <th scope="col">Rôle</th>
                                <th scope="col">Permission RH</th>
                                <th scope="col">Service ou département</th>
                                <th scope="col">Statut</th>
                                <th scope="col">ID</th>
                                <th scope="col">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($users as $employee)
                                <tr>
                                    <td class="min-w-43">
                                        <a href="{{ route('users.show', $employee) }}" class="flex items-center gap-2.5 text-brand-800 hover:underline"
                                            aria-label="Voir le profil de {{ $employee->nom }}" title="Voir le profil">
                                            <x-ui.avatar :name="$employee->nom" :src="$employee->profilePhotoUrl()" class="size-9 text-sm" />
                                            <span class="wrap-break-word font-semibold">{{ $employee->nom }}</span>
                                        </a>
                                    </td>
                                    <td><span class="wrap-break-word text-muted">{{ $employee->email }}</span></td>
                                    <td>{{ $employee->roleLabel() }}</td>
                                    <td>{{ $employee->hrPermissionLabel() }}</td>
                                    <td class="min-w-36">{{ $employee->service?->nom ?? 'Non renseigné' }}</td>
                                    <td>
                                        <span class="ui-badge {{ $employee->status === 'actif' ? 'ui-badge-success' : 'ui-badge-neutral' }}">
                                            {{ $employee->status === 'actif' ? 'Actif' : 'Inactif' }}
                                        </span>
                                    </td>
                                    <td class="tabular-nums text-muted">{{ $employee->id }}</td>
                                    <td>
                                        <div class="flex flex-wrap items-center gap-1.5">
                                            <a href="{{ route('users.edit', $employee) }}" class="ui-button ui-button-secondary ui-button-small"
                                                aria-label="Modifier le compte de {{ $employee->nom }}" title="Modifier le compte">
                                                <x-ui.icon name="edit" class="size-4" />
                                            </a>
                                            <form action="{{ route('users.destroy', $employee) }}" method="POST"
                                                onsubmit="return confirm('Supprimer définitivement ce compte ?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="ui-button ui-button-danger ui-button-small"
                                                    aria-label="Supprimer le compte de {{ $employee->nom }}" title="Supprimer le compte">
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
            </div>
        </section>
    </div>
@endsection
