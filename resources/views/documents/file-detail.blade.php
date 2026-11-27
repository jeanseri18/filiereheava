@extends('layouts.app')
@section('title', $file->name)

@section('content')
    @php
        $folder = $file->document;
        $owner = $file->creator ?? $folder?->creator;
        $content = route('documents.files.content', $file);
        $download = route('documents.files.content', ['file' => $file, 'download' => 1]);
    @endphp
    <div class="ui-page">
        <x-ui.archive-entry-heading :title="$file->name" :kind="$folder ? 'Fichier dans un dossier' : 'Fichier indépendant'"
            icon="file" :back-href="$folder ? route('documents.show', $folder) : route('documents.files.index')"
            :back-label="$folder ? 'Retour au dossier' : 'Retour aux fichiers'">
            <x-slot:meta>
                <span class="rounded-md border border-white/40 px-2 py-0.5 text-xs font-semibold">{{ $file->extension() }}</span>
                <span>{{ \Illuminate\Support\Number::fileSize($file->size, 1) }}</span>
                @if ($file->created_at)
                    <time datetime="{{ $file->created_at->toDateString() }}">{{ $file->created_at->format('d/m/Y') }}</time>
                @endif
            </x-slot:meta>
            <x-slot:actions>
                @can('update', $file)
                    <a href="{{ route('documents.files.edit', $file) }}" class="ui-button border-white/60 text-white hover:bg-white/15">
                        <x-ui.icon name="edit" class="size-4" /> Modifier
                    </a>
                @endcan
                <a href="{{ $download }}" class="ui-button bg-white text-brand-950 hover:bg-slate-50">
                    <x-ui.icon name="download" class="size-4" /> Télécharger
                </a>
                @can('delete', $file)
                    @include('documents.delete-file', ['action' => route('documents.files.destroy', $file), 'name' => $file->name])
                @endcan
            </x-slot:actions>
        </x-ui.archive-entry-heading>
        <x-ui.feedback />

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,2fr)_minmax(0,1fr)]">
            <section class="ui-card overflow-hidden" aria-labelledby="file-preview">
                <div class="ui-section-head flex flex-wrap items-center justify-between gap-2">
                    <h2 id="file-preview" class="text-base">Aperçu</h2>
                    @if ($file->canPreview())
                        <a href="{{ $content }}" target="_blank" rel="noopener" class="ui-button ui-button-secondary ui-button-small">
                            <x-ui.icon name="eye" class="size-4" /> Ouvrir en plein écran
                        </a>
                    @endif
                </div>
                @if ($file->mime_type === 'application/pdf')
                    <iframe src="{{ $content }}" title="Aperçu du PDF" class="block h-[65vh] min-h-96 w-full bg-slate-100" loading="lazy"></iframe>
                @elseif ($file->canPreview())
                    <div class="grid min-h-52 place-items-center bg-slate-100 p-4 sm:p-6">
                        <img src="{{ $content }}" alt="Aperçu du fichier" class="max-h-[70vh] max-w-full rounded-lg object-contain" loading="lazy">
                    </div>
                @else
                    <x-ui.empty-state icon="file" title="Aperçu indisponible pour ce format"
                        description="Télécharge le fichier pour l’ouvrir sur ton appareil." />
                @endif
            </section>
            <aside class="min-w-0 space-y-5">
                <x-ui.archive-labels :entry="$file" />
                <section class="ui-card">
                    <div class="ui-section-head flex items-center gap-2">
                        <x-ui.icon name="folder" class="size-5 text-brand-800" />
                        <h2 class="text-base">Emplacement</h2>
                    </div>
                    <dl class="space-y-3 p-4 text-sm sm:p-6">
                        @if ($folder)
                            <div>
                                <dt class="text-xs font-medium text-muted">Dossier</dt>
                                <dd class="mt-1"><a href="{{ route('documents.show', $folder) }}" class="wrap-break-word font-semibold text-brand-800 hover:underline">{{ $folder->nom }}</a></dd>
                            </div>
                        @endif
                        <div>
                            <dt class="text-xs font-medium text-muted">Propriétaire</dt>
                            <dd class="mt-1 wrap-break-word font-semibold">{{ $owner?->nom ?? 'Non renseigné' }}</dd>
                        </div>
                        <div>
                            <dt class="text-xs font-medium text-muted">Partage</dt>
                            <dd class="mt-1 font-semibold">
                                {{ \Illuminate\Support\Str::ucfirst($folder?->type_share ?? $file->type_share) }}
                                @if ($folder)<span class="font-normal text-muted">· Défini par le dossier</span>@endif
                            </dd>
                        </div>
                        @can('update', $file)
                            @unless ($folder)
                                @php
                                    $recipients = match ($file->type_share) {
                                        'privé' => $file->sharedUsers->pluck('nom'),
                                        'groupe' => $file->sharedGroups->pluck('nom'),
                                        default => collect(),
                                    };
                                @endphp
                                @if ($recipients->isNotEmpty())
                                    <div>
                                        <dt class="text-xs font-medium text-muted">Partagé avec</dt>
                                        <dd class="mt-1 wrap-break-word font-semibold">{{ $recipients->join(', ') }}</dd>
                                    </div>
                                @endif
                            @endunless
                        @endcan
                    </dl>
                </section>
            </aside>
        </div>
    </div>
@endsection
