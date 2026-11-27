@extends('layouts.app')
@section('title', 'Archives')

@section('content')
    <div class="ui-page">
        <x-ui.page-heading title="Archives" description="Recherche des dossiers et gère leur archivage." />
        <x-ui.feedback />

        <form role="search" method="GET" action="{{ route('archives.index') }}" class="ui-card grid items-end gap-3 p-4 sm:grid-cols-2 sm:p-5 xl:grid-cols-[minmax(0,1.25fr)_minmax(0,1fr)_minmax(0,1fr)_auto]">
            <div>
                <label for="archive-name" class="ui-label">Nom du dossier</label>
                <input id="archive-name" type="search" name="nom" class="ui-input" value="{{ request('nom') }}">
            </div>
            <div>
                <label for="archive-sharing" class="ui-label">Partage</label>
                <select id="archive-sharing" name="type_share" class="ui-input">
                    <option value="">Tous les types</option>
                    @foreach ($typesShare as $share)
                        <option value="{{ $share }}" @selected(request('type_share') === $share)>{{ \Illuminate\Support\Str::ucfirst($share) }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label for="archive-status" class="ui-label">Statut</label>
                <select id="archive-status" name="status" class="ui-input">
                    <option value="">Tous les statuts</option>
                    @foreach ($statuses as $status)
                        <option value="{{ $status }}" @selected(request('status') === $status)>{{ $status === \App\Models\Document::STATUS_ARCHIVED ? 'Archivé' : 'Disponible' }}</option>
                    @endforeach
                </select>
            </div>
            <div class="flex flex-wrap gap-2">
                <button type="submit" class="ui-button ui-button-primary"><x-ui.icon name="search" class="size-4" /> Rechercher</button>
                <a href="{{ route('archives.index') }}" class="ui-button ui-button-secondary">Réinitialiser</a>
            </div>
        </form>

        <section class="ui-card p-3.5 sm:p-5">
            <x-ui.data-table :client-pages="false">
                <table class="ui-table">
                    <thead>
                        <tr>
                            <th scope="col">Nom</th>
                            <th scope="col">Type</th>
                            <th scope="col">Partage</th>
                            <th scope="col">Statut</th>
                            <th scope="col">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($documents as $document)
                            <tr>
                                <td><a href="{{ route('documents.show', $document) }}" class="font-semibold text-brand-800 hover:underline">{{ $document->nom }}</a></td>
                                <td>{{ $document->typeLabel?->name ?? $document->type_doc ?? 'Document' }}</td>
                                <td>{{ $document->type_share }}</td>
                                <td><x-ui.document-status :status="$document->status" /></td>
                                <td>
                                    <div class="flex flex-wrap gap-1.5">
                                        @if ($document->attachmentCount())
                                            <a href="{{ route('documents.show', $document) }}#fichiers" class="ui-button ui-button-secondary ui-button-small">
                                                <x-ui.icon name="file" class="size-4" /> Fichiers
                                            </a>
                                        @endif
                                        @can('update', $document)
                                            <form method="POST" action="{{ route($document->isArchived() ? 'archives.unarchive' : 'archives.archive', $document) }}">
                                                @csrf
                                                <button type="submit" class="ui-button ui-button-secondary ui-button-small">
                                                    {{ $document->isArchived() ? 'Désarchiver' : 'Archiver' }}
                                                </button>
                                            </form>
                                        @endcan
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-8 text-center text-slate-500">Aucun dossier trouvé.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </x-ui.data-table>
        </section>
        {{ $documents->withQueryString()->onEachSide(1)->links('documents.pagination', ['entryName' => 'dossiers']) }}
    </div>
@endsection
