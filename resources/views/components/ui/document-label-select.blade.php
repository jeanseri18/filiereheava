@props(['category', 'options', 'selected' => null, 'storeUrl' => null])

@php
    $field = $category->field();
    $selected = is_scalar($selected) ? (string) $selected : '';
@endphp

<div class="relative" x-data="documentLabelSelect(@js($options), @js($selected), @js($storeUrl))"
    x-on:click.outside="if (open) close()" x-on:keydown.escape.stop="if (open) close(true)">
    <label for="{{ $field }}" class="ui-label">
        {{ $category->title() }}
        @if ($category->required()) <span class="text-red-700" aria-hidden="true">*</span> @endif
    </label>
    <select id="{{ $field }}" name="{{ $field }}" class="ui-input" x-show="false" x-bind:disabled="true"
        @required($category->required())>
        <option value="">Choisir</option>
        @foreach ($options as $option)
            <option value="{{ $option['id'] }}" @selected($selected === (string) $option['id'])>{{ $option['name'] }}</option>
        @endforeach
    </select>

    <input type="hidden" name="{{ $field }}" x-bind:value="value" x-bind:disabled="false" disabled>
    <div x-cloak>
        <button type="button" id="{{ $field }}-picker" x-ref="trigger" x-on:click="toggle()"
            aria-controls="{{ $field }}-options" aria-expanded="false" x-bind:aria-expanded="open.toString()"
            aria-label="{{ $category->title() }}" class="ui-input flex items-center justify-between gap-2 text-left">
            <span class="min-w-0 truncate" x-text="selection ? selection.name + (selection.active ? '' : ' (désactivée)') : 'Choisir'"></span>
            <x-ui.icon name="chevron" class="size-4 text-muted" />
        </button>

        <div id="{{ $field }}-options" x-show="open" x-transition.opacity.duration.120ms
            class="absolute inset-x-0 z-20 mt-1 space-y-2 rounded-xl border border-line bg-white p-2 shadow-lg">
            <label for="{{ $field }}-search" class="sr-only">Rechercher {{ $category->title() }}</label>
            <input id="{{ $field }}-search" type="search" x-ref="search" x-model="query" placeholder="Rechercher"
                class="ui-input" x-on:keydown.enter.prevent="if (matches.length === 1) select(matches[0].id)">

            <div class="max-h-44 space-y-1 overflow-auto">
                @unless ($category->required())
                    <button type="button" class="block w-full rounded-lg px-3 py-2 text-left text-sm text-muted hover:bg-slate-50"
                        x-on:click="select('')">Aucune valeur</button>
                @endunless
                <template x-for="option in matches" x-bind:key="option.id">
                    <button type="button" class="block w-full wrap-break-word rounded-lg px-3 py-2 text-left text-sm hover:bg-slate-50"
                        x-on:click="select(option.id)" x-bind:aria-pressed="String(option.id) === value"
                        x-bind:class="String(option.id) === value && 'font-semibold text-brand-800'"
                        x-text="option.name + (option.active ? '' : ' (désactivée)')"></button>
                </template>
                <p x-show="!matches.length" class="px-3 py-2 text-sm text-muted">Aucun résultat</p>
            </div>

            @if ($storeUrl)
                <div class="border-t border-line pt-2">
                    <button type="button" x-show="!adding" x-on:click="startAdd()" class="ui-button ui-button-secondary ui-button-small">
                        <x-ui.icon name="plus" class="size-4" /> Ajouter une valeur
                    </button>
                    <div x-show="adding" class="space-y-2">
                        <label for="{{ $field }}-new" class="ui-label">Nouvelle valeur</label>
                        <input id="{{ $field }}-new" x-ref="newName" x-model="name" class="ui-input"
                            maxlength="{{ $category === \App\Enums\DocumentLabelCategory::Year ? 4 : 255 }}"
                            @if ($category === \App\Enums\DocumentLabelCategory::Year) inputmode="numeric" @endif
                            x-on:keydown.enter.prevent.stop="createValue()">
                        <button type="button" class="ui-button ui-button-primary ui-button-small" x-on:click="createValue()" x-bind:disabled="saving">
                            Enregistrer
                        </button>
                        <p x-show="error" role="alert" x-text="error" class="text-sm text-red-700"></p>
                    </div>
                </div>
            @endif
        </div>
    </div>
    @error($field)
        <p class="mt-1 text-sm text-red-700">{{ $message }}</p>
    @enderror
</div>
