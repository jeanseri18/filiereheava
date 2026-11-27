@props(['name', 'label', 'options', 'selected' => []])

<legend class="ui-label">{{ $label }}</legend>
<div x-data="{ query: '' }" class="space-y-2">
    <input type="search" x-model="query" aria-label="Rechercher dans {{ $label }}" placeholder="Rechercher" class="ui-input">
    <div class="max-h-48 space-y-1 overflow-y-auto rounded-xl border border-slate-200 p-2">
        @forelse ($options as $option)
            <label data-label="{{ $option->nom }}" x-show="$el.dataset.label.toLowerCase().includes(query.trim().toLowerCase())"
                class="flex cursor-pointer items-center gap-2 rounded-lg px-2 py-1.5 text-sm hover:bg-slate-50">
                <input type="checkbox" name="{{ $name }}[]" value="{{ $option->id }}"
                    class="size-4 accent-brand-600" @checked(in_array((string) $option->id, $selected, true))>
                {{ $option->nom }}
            </label>
        @empty
            <p class="px-2 py-1.5 text-sm text-slate-600">Aucune option disponible.</p>
        @endforelse
    </div>
</div>
