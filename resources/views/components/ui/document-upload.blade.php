@props(['id', 'multiple' => true, 'required' => false])

<div @if ($multiple) x-data="documentUpload({{ (int) ini_get('max_file_uploads') }})" @endif>
    <label for="{{ $id }}" class="ui-label">{{ $multiple ? 'Fichiers' : 'Fichier' }}</label>
    <input type="file" id="{{ $id }}" name="files[]" class="ui-input min-h-11"
        accept=".pdf,.doc,.docx,.txt,.ppt,.pptx,.xls,.xlsx,.png,.jpg,.jpeg" @required($required)
        @if ($multiple)
            multiple x-ref="input" x-on:change="select($el)"
            aria-describedby="{{ $id }}-help {{ $id }}-error"
        @endif>
    @if ($multiple)
        <p id="{{ $id }}-help" class="mt-1 text-sm text-muted">
            Tu peux sélectionner plusieurs fichiers à la fois.
            <span x-cloak x-show="canAccumulate">Tu peux aussi rouvrir le sélecteur pour en ajouter d’autres.</span>
        </p>
        <p id="{{ $id }}-error" role="alert" class="mt-1 text-sm font-medium text-red-700" x-cloak x-show="error" x-text="error"></p>
        <ul x-show="files.length" x-cloak class="ui-list mt-3 text-sm text-ink" aria-label="Fichiers sélectionnés">
            <template x-for="(file, index) in files" x-bind:key="index">
                <li class="ui-list-item flex items-center justify-between gap-3">
                    <span class="flex min-w-0 items-center gap-2">
                        <x-ui.icon name="file" class="size-4 text-brand-800" />
                        <span class="min-w-0 wrap-break-word" x-text="file.name"></span>
                    </span>
                    <button x-show="canAccumulate" type="button" class="ui-button ui-button-small ui-button-secondary shrink-0"
                        x-bind:aria-label="'Retirer ' + file.name" x-on:click="remove(index)">Retirer</button>
                </li>
            </template>
        </ul>
    @endif
</div>
