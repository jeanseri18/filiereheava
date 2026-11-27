@props(['entry'])

@php
    use App\Enums\DocumentLabelCategory;

    $labels = $entry->labelNames();
    $categories = [DocumentLabelCategory::Year, DocumentLabelCategory::Type, DocumentLabelCategory::Project,
        DocumentLabelCategory::Sector, DocumentLabelCategory::Service];
@endphp

<section class="ui-card">
    <div class="ui-section-head flex items-center gap-2">
        <x-ui.icon name="tag" class="size-5 text-brand-800" />
        <h2 class="text-base">Étiquettes</h2>
    </div>
    <div class="space-y-4 p-4 sm:p-6">
        <dl class="grid grid-cols-2 gap-x-4 gap-y-4">
            @foreach ($categories as $category)
                <div class="{{ $category === DocumentLabelCategory::Service ? 'col-span-full' : '' }} min-w-0">
                    <dt class="text-xs font-medium text-muted">{{ $category->title() }}</dt>
                    <dd class="mt-1 wrap-break-word text-sm font-semibold text-ink">{{ $labels[$category->title()] ?? 'Non renseigné' }}</dd>
                </div>
            @endforeach
        </dl>
        @if ($entry->labelSource() !== $entry)
            <p class="border-t border-line pt-3 text-xs text-muted">Étiquettes héritées du dossier.</p>
        @endif
        @unless ($entry->classified())
            <span class="ui-badge ui-badge-warning">À classer</span>
        @endunless
    </div>
</section>
