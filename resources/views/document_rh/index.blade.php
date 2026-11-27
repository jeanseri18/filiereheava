@extends('layouts.apprh')
@section('title', 'Documents du personnel')

@section('content')
    @php($canManage = in_array(auth()->user()?->permissionrh, ['rh', 'valideur'], true))
    <div class="ui-page">
        <x-ui.page-heading :title="$canManage ? 'Documents du personnel' : 'Mes documents RH'">
            <x-slot:actions>
                <a href="{{ route('document_rh.create') }}" class="ui-button ui-button-primary">
                    <x-ui.icon name="plus" class="size-4" /> Ajouter un document
                </a>
            </x-slot:actions>
        </x-ui.page-heading>

        <x-ui.feedback />

        <section class="ui-card flex flex-wrap items-center gap-4 p-4 sm:p-5" aria-label="Votre dossier">
            <x-ui.avatar :name="$user->nom" :src="$user->profilePhotoUrl()" class="size-13 text-lg" />
            <div class="min-w-0 flex-1">
                <h2 class="text-base">{{ $user->nom }}</h2>
                <p class="mt-1 wrap-break-word text-sm text-muted">{{ $user->email }}</p>
            </div>
            <dl class="grid w-full grid-cols-2 gap-x-5 gap-y-2 border-t border-line pt-3 text-sm sm:w-auto sm:grid-cols-3 sm:border-0 sm:pt-0">
                <div><dt class="text-xs text-muted">Poste</dt><dd class="font-medium">{{ $user->fonction ?: '—' }}</dd></div>
                <div><dt class="text-xs text-muted">Service</dt><dd class="font-medium">{{ $user->service?->nom ?? '—' }}</dd></div>
                <div><dt class="text-xs text-muted">Matricule</dt><dd class="font-medium">{{ $user->matricule ?: '—' }}</dd></div>
                <div><dt class="text-xs text-muted">N° CNPS</dt><dd class="font-medium">{{ $user->numcnps ?: '—' }}</dd></div>
                <div><dt class="text-xs text-muted">Rôle</dt><dd class="font-medium">{{ ucfirst($user->role) }}</dd></div>
                <div><dt class="text-xs text-muted">Statut</dt><dd class="font-medium">{{ ucfirst($user->status) }}</dd></div>
            </dl>
        </section>

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table>
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th>Document</th>
                            <th>Utilisateur</th>
                            <th>Catégorie</th>
                            <th>Sous-catégorie</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($documents as $document)
                            @php($extension = strtolower(pathinfo($document->file_url ?? '', PATHINFO_EXTENSION)))
                            @php($preview = in_array($extension, ['jpg', 'jpeg', 'png', 'gif', 'pdf'], true))
                            <tr>
                                <td class="font-medium">{{ $document->nom_document }}</td>
                                <td>{{ $document->user?->nom ?? 'Utilisateur indisponible' }}</td>
                                <td>{{ $document->categorie?->nom ?? '—' }}</td>
                                <td>{{ $document->sousCategorie?->nom ?? '—' }}</td>
                                <td>
                                    <div class="flex flex-wrap items-center gap-1.5">
                                        @if ($document->file_url)
                                            <a href="{{ asset('storage/' . $document->file_url) }}" class="ui-button ui-button-secondary ui-button-small"
                                                @if ($preview) target="_blank" rel="noopener" @else download @endif>
                                                <x-ui.icon :name="$preview ? 'eye' : 'download'" class="size-4" />
                                                {{ $preview ? 'Voir' : 'Télécharger' }}
                                            </a>
                                        @endif
                                        <a href="{{ route('document_rh.edit', $document->id) }}" class="ui-button ui-button-secondary ui-button-small">Modifier</a>
                                        <form action="{{ route('document_rh.destroy', $document->id) }}" method="POST">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="ui-button ui-button-danger ui-button-small">Supprimer</button>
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
