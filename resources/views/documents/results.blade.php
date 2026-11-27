<section aria-label="Résultats">
    <p class="mb-3 text-sm font-medium text-muted">{{ $documents->total() }} {{ $documents->total() === 1 ? 'dossier' : 'dossiers' }}</p>

    <div class="grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($documents as $document)
            @php($fileCount = $document->attachmentCount())
            <article class="ui-card flex min-w-0 flex-col p-4 transition-colors hover:border-brand-300 focus-within:border-brand-600">
                <div class="flex items-center justify-between gap-2">
                    <span class="ui-icon-box size-9"><x-ui.icon name="folder" class="size-5" /></span>
                    <x-ui.document-status :status="$document->status" />
                </div>
                <h2 class="mt-3 line-clamp-3 text-sm leading-5 wrap-anywhere">
                    <a href="{{ route('documents.show', $document) }}" title="{{ $document->nom }}"
                        class="hover:text-brand-800 hover:underline">{{ $document->nom }}</a>
                </h2>
                <p class="mt-1 text-xs wrap-anywhere text-muted">
                    {{ $document->creator?->nom ?? 'Auteur non renseigné' }}
                    @if ($document->created_at)
                        <span aria-hidden="true"> · </span>
                        <time datetime="{{ $document->created_at->toDateString() }}">{{ $document->created_at->format('d/m/Y') }}</time>
                    @endif
                </p>
                <p class="mt-1 text-xs text-muted">
                    {{ $fileCount }} {{ $fileCount === 1 ? 'fichier' : 'fichiers' }} · Partage {{ $document->type_share }}
                </p>

                <div class="mt-3 flex grow flex-wrap content-start items-start gap-1.5">
                    @foreach ($document->labelNames() as $label => $value)
                        <span class="ui-badge ui-badge-neutral max-w-full wrap-anywhere whitespace-normal" title="{{ $label }}">{{ $value }}</span>
                    @endforeach
                    @unless ($document->classified())
                        <span class="ui-badge ui-badge-warning">À classer</span>
                    @endunless
                </div>

                <div class="mt-3 flex flex-wrap items-center justify-between gap-2 border-t border-line pt-3">
                    <a href="{{ route('documents.show', $document) }}" class="ui-button ui-button-secondary ui-button-small shrink-0"
                        aria-label="Ouvrir {{ $document->nom }}">
                        Ouvrir <x-ui.icon name="arrow-right" class="size-4" />
                    </a>
                    @can('update', $document)
                        <div class="flex items-center gap-1.5">
                            <a href="{{ route('documents.edit', $document) }}" class="ui-button ui-button-secondary ui-button-small"
                                aria-label="Modifier {{ $document->nom }}" title="Modifier">
                                <x-ui.icon name="edit" class="size-4" />
                            </a>
                            <form action="{{ route('documents.destroy', $document) }}" method="POST" onsubmit="return confirm('Supprimer ce dossier et ses fichiers ?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="ui-button ui-button-danger ui-button-small"
                                    aria-label="Supprimer {{ $document->nom }}" title="Supprimer">
                                    <x-ui.icon name="trash" class="size-4" />
                                </button>
                            </form>
                        </div>
                    @endcan
                </div>
            </article>
        @empty
            <div class="ui-card col-span-full">
                <x-ui.empty-state icon="folder" title="Aucun dossier trouvé" description="Tu peux modifier la recherche ou les étiquettes sélectionnées." />
            </div>
        @endforelse
    </div>

    {{ $documents->onEachSide(1)->links('documents.pagination', ['entryName' => 'dossiers']) }}
</section>
