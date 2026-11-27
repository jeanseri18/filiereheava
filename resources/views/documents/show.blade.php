@extends('layouts.app')
@section('title', $document->nom)

@section('content')
    @php
        $recipients = match ($document->type_share) {
            'privé' => $document->sharedUsers->pluck('nom')->unique(),
            'groupe' => $document->sharedGroups->pluck('nom')->unique(),
            default => collect(),
        };
        $count = $document->attachmentCount();
    @endphp

    <div class="ui-page">
        <x-ui.archive-entry-heading :title="$document->nom" kind="Dossier" icon="folder"
            :back-href="route('documents.index')" back-label="Retour aux dossiers">
            <x-slot:meta>
                <span>{{ $count }} {{ $count === 1 ? 'fichier' : 'fichiers' }}</span>
                <span class="rounded-md border border-white/40 px-2 py-0.5 text-xs font-semibold">{{ $document->isArchived() ? 'Archivé' : 'Disponible' }}</span>
            </x-slot:meta>
            @can('update', $document)
                <x-slot:actions>
                    <a href="{{ route('documents.edit', $document) }}" class="ui-button border-white/60 text-white hover:bg-white/15">
                        <x-ui.icon name="edit" class="size-4" /> Modifier le dossier
                    </a>
                    <a href="#verser-fichiers" class="ui-button bg-white text-brand-950 hover:bg-slate-50">
                        <x-ui.icon name="plus" class="size-4" /> Ajouter des fichiers
                    </a>
                </x-slot:actions>
            @endcan
        </x-ui.archive-entry-heading>
        <x-ui.feedback />

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <section id="fichiers" class="ui-card min-w-0" aria-labelledby="file-list">
                <div class="ui-section-head flex flex-wrap items-center justify-between gap-2">
                    <h2 id="file-list" class="text-base">Fichiers du dossier</h2>
                    <span class="text-sm text-muted">{{ $count }} {{ $count === 1 ? 'fichier' : 'fichiers' }}</span>
                </div>

                @if ($count)
                    <ul class="divide-y divide-line">
                        @foreach ($document->files as $file)
                            <li class="flex flex-wrap items-center justify-between gap-3 p-4 sm:px-6">
                                <div class="flex min-w-0 flex-1 items-center gap-3">
                                    <span class="ui-icon-box size-9"><x-ui.icon name="file" class="size-4" /></span>
                                    <div class="min-w-0">
                                        <a href="{{ route('documents.files.detail', $file) }}"
                                            class="wrap-break-word text-sm font-semibold hover:text-brand-800 hover:underline">{{ $file->name }}</a>
                                        <p class="mt-0.5 text-xs text-muted">
                                            {{ $file->extension() }} · {{ \Illuminate\Support\Number::fileSize($file->size, 1) }}
                                        </p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <a href="{{ route('documents.files.detail', $file) }}" class="ui-button ui-button-secondary ui-button-small">
                                        <x-ui.icon name="eye" class="size-4" /> Ouvrir
                                    </a>
                                    <a href="{{ route('documents.files.content', ['file' => $file, 'download' => 1]) }}" class="ui-button ui-button-secondary ui-button-small"
                                        aria-label="Télécharger {{ $file->name }}" title="Télécharger">
                                        <x-ui.icon name="download" class="size-4" />
                                    </a>
                                    @can('update', $file)
                                        <a href="{{ route('documents.files.edit', $file) }}" class="ui-button ui-button-secondary ui-button-small"
                                            aria-label="Modifier {{ $file->name }}">
                                            <x-ui.icon name="edit" class="size-4" /> Modifier
                                        </a>
                                    @endcan
                                    @can('delete', $file)
                                        @include('documents.delete-file', ['action' => route('documents.files.destroy', $file), 'name' => $file->name, 'small' => true])
                                    @endcan
                                </div>
                            </li>
                        @endforeach
                        @if ($document->file_url)
                            <li class="flex flex-wrap items-center justify-between gap-3 p-4 sm:px-6">
                                <div class="flex min-w-0 flex-1 items-center gap-3">
                                    <span class="ui-icon-box size-9"><x-ui.icon name="file" class="size-4" /></span>
                                    <div class="min-w-0">
                                        <p class="wrap-break-word text-sm font-semibold">{{ basename($document->file_url) }}</p>
                                        <p class="mt-0.5 text-xs text-muted">{{ $legacyAvailable ? 'Fichier d’origine' : 'Fichier d’origine indisponible' }}</p>
                                    </div>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    @if ($legacyAvailable)
                                        @if (in_array(strtolower(pathinfo($document->file_url, PATHINFO_EXTENSION)), ['pdf', 'jpg', 'jpeg', 'png'], true))
                                            <a href="{{ route('documents.files.legacy', $document) }}" target="_blank" rel="noopener" class="ui-button ui-button-secondary ui-button-small">
                                                <x-ui.icon name="eye" class="size-4" /> Aperçu
                                            </a>
                                        @endif
                                        <a href="{{ route('documents.files.legacy', ['document' => $document, 'download' => 1]) }}" class="ui-button ui-button-secondary ui-button-small">
                                            <x-ui.icon name="download" class="size-4" /> Télécharger
                                        </a>
                                    @endif
                                    @can('delete', \App\Models\DocumentFile::class)
                                        @include('documents.delete-file', ['action' => route('documents.files.legacy.destroy', $document), 'name' => basename($document->file_url), 'small' => true])
                                    @endcan
                                </div>
                            </li>
                        @endif
                    </ul>
                @else
                    <x-ui.empty-state icon="folder" title="Ce dossier est vide" />
                @endif

                @can('update', $document)
                    <form id="verser-fichiers" action="{{ route('documents.files.store', $document) }}" method="POST" enctype="multipart/form-data"
                        class="scroll-mt-20 space-y-3 border-t border-line p-4 sm:px-6">
                        @csrf
                        <x-ui.document-upload id="additional-files" :required="true" />
                        <p class="text-sm text-muted">Les fichiers ajoutés ici reprennent les étiquettes du dossier.</p>
                        <div class="flex flex-wrap items-center gap-2">
                            <button type="submit" class="ui-button ui-button-primary">
                                <x-ui.icon name="plus" class="size-4" /> Ajouter les fichiers
                            </button>
                            <a href="{{ route('documents.files.create', ['dossier' => $document->id]) }}" class="ui-button ui-button-secondary">
                                <x-ui.icon name="tag" class="size-4" /> Ajouter un fichier avec ses propres étiquettes
                            </a>
                        </div>
                    </form>
                @endcan
            </section>

            <aside class="min-w-0 space-y-5">
                <x-ui.archive-labels :entry="$document" />
                <section class="ui-card">
                    <div class="ui-section-head flex items-center gap-2">
                        <x-ui.icon name="share" class="size-5 text-brand-800" />
                        <h2 class="text-base">Accès au dossier</h2>
                    </div>
                    <dl class="grid gap-4 p-4 text-sm sm:p-6">
                        <div><dt class="text-xs text-muted">Créé par</dt><dd class="mt-1 font-semibold">{{ $document->creator?->nom ?? 'Non renseigné' }}</dd></div>
                        <div><dt class="text-xs text-muted">Partage</dt><dd class="mt-1 font-semibold">{{ \Illuminate\Support\Str::ucfirst($document->type_share) }}</dd></div>
                        @if ($recipients->isNotEmpty())
                            <div><dt class="text-xs text-muted">Partagé avec</dt><dd class="mt-1 wrap-break-word font-semibold">{{ $recipients->join(', ') }}</dd></div>
                        @endif
                    </dl>
                </section>
            </aside>
        </div>
    </div>
@endsection
