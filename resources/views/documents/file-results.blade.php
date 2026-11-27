<section aria-label="Fichiers trouvés">
    <p class="mb-3 text-sm font-medium text-muted">{{ $documents->total() }} {{ $documents->total() === 1 ? 'fichier' : 'fichiers' }}</p>

    <div class="grid gap-3.5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
        @forelse ($documents as $file)
            <article class="ui-card flex min-w-0 flex-col p-4 transition-colors hover:border-brand-300 focus-within:border-brand-600">
                <div class="flex items-center justify-between gap-2">
                    <span class="ui-icon-box size-9"><x-ui.icon name="file" class="size-5" /></span>
                    <span class="ui-badge ui-badge-neutral">{{ $file->extension() }}</span>
                </div>
                <h2 class="mt-3 line-clamp-3 text-sm leading-5 wrap-anywhere">
                    <a href="{{ route('documents.files.detail', $file) }}" title="{{ $file->name }}"
                        class="hover:text-brand-800 hover:underline">{{ $file->name }}</a>
                </h2>
                <p class="mt-1 text-xs text-muted">
                    {{ \Illuminate\Support\Number::fileSize($file->size, 1) }}
                    @if ($file->created_at)
                        · <time datetime="{{ $file->created_at->toDateString() }}">{{ $file->created_at->format('d/m/Y') }}</time>
                    @endif
                </p>
                <div class="mt-3 flex grow flex-wrap content-start items-start gap-1.5">
                    @foreach ($file->labelNames() as $label => $value)
                        <span class="ui-badge ui-badge-neutral max-w-full wrap-anywhere whitespace-normal" title="{{ $label }}">{{ $value }}</span>
                    @endforeach
                    @unless ($file->classified())
                        <span class="ui-badge ui-badge-warning">À classer</span>
                    @endunless
                </div>
                <div class="mt-3 flex items-center justify-between gap-2 border-t border-line pt-3">
                    @if ($file->document)
                        <a class="inline-flex min-w-0 items-center gap-1.5 text-xs font-medium text-muted hover:text-brand-800 hover:underline"
                            href="{{ route('documents.show', $file->document) }}">
                            <x-ui.icon name="folder" class="size-4" /><span class="min-w-0 wrap-anywhere">{{ $file->document->nom }}</span>
                        </a>
                    @else
                        <span class="text-xs font-medium text-muted">Fichier indépendant</span>
                    @endif
                    <a href="{{ route('documents.files.detail', $file) }}" class="ui-button ui-button-secondary ui-button-small shrink-0"
                        aria-label="Ouvrir {{ $file->name }}">
                        Ouvrir <x-ui.icon name="arrow-right" class="size-4" />
                    </a>
                </div>
                @can('delete', $file)
                    <div class="mt-2 flex flex-wrap justify-end gap-2">
                        <a href="{{ route('documents.files.edit', $file) }}" class="ui-button ui-button-secondary ui-button-small"
                            aria-label="Modifier {{ $file->name }}">
                            <x-ui.icon name="edit" class="size-4" /> Modifier
                        </a>
                        @include('documents.delete-file', ['action' => route('documents.files.destroy', $file), 'name' => $file->name, 'small' => true])
                    </div>
                @endcan
            </article>
        @empty
            <div class="ui-card col-span-full">
                <x-ui.empty-state icon="file" title="Aucun fichier trouvé" description="Modifie la recherche ou ajoute un fichier." />
            </div>
        @endforelse
    </div>
    {{ $documents->onEachSide(1)->links('documents.pagination', ['entryName' => 'fichiers']) }}
</section>
