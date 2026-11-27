@php
    $source = $entry?->labelSource();
@endphp
<div class="grid gap-4 sm:grid-cols-2">
    @foreach (\App\Enums\DocumentLabelCategory::cases() as $category)
        @php
            $options = $labelOptions[$category->value];
            $selection = $source?->{$category->field()};
            if (! $entry?->exists && $category === \App\Enums\DocumentLabelCategory::Year) {
                $selection = $options->firstWhere('name', '2026')['id'] ?? null;
            }
        @endphp
        <x-ui.document-label-select :category="$category" :options="$options"
            :selected="old($category->field(), $selection)"
            :store-url="auth()->user()->can('manage-document-labels') ? route('document-labels.store', $category->value) : null" />
    @endforeach
</div>
