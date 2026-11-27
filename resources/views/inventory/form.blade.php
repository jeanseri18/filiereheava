@extends('layouts.inventory')
@section('title', $item->exists ? 'Modifier la fiche' : 'Ajouter du matériel')

@section('content')
    @php
        $reviewQuantity = $item->exists && $item->quantity !== 1;
    @endphp
    <div class="ui-page">
        <x-ui.page-heading :title="$item->exists ? 'Modifier la fiche' : 'Ajouter du matériel'"
            :back-href="$item->exists ? route('inventory.show', $item) : route('inventory.index')"
            :back-label="$item->exists ? 'Retour à la fiche' : 'Retour à l’inventaire'" />
        <x-ui.feedback />

        <form method="POST" action="{{ $item->exists ? route('inventory.update', $item) : route('inventory.store') }}"
            x-data="{
                sector: @js(old('sector_code', $item->sector_code) ?? ''),
                type: @js(old('type_code', $item->type_code) ?? ''),
                suffix: @js($item->exists ? $item->codeSuffix() : '…'),
                quantity: @js($reviewQuantity ? (string) old('quantity', $item->quantity) : '1'),
            }" class="space-y-5">
            @csrf
            @if ($item->exists)
                @method('PUT')
            @endif
            <div class="grid items-start gap-5 xl:grid-cols-[minmax(0,2fr)_minmax(0,3fr)]">
                <section class="ui-card">
                    <div class="ui-section-head flex items-center gap-2">
                        <x-ui.icon name="tag" class="size-5 text-brand-800" /> <h2 class="text-base">Secteur et codification</h2>
                    </div>
                    <div class="ui-pane">
                        <div>
                            <label for="sector-code" class="ui-label">Secteur</label>
                            <select id="sector-code" name="sector_code" class="ui-input" x-model="sector" required>
                                <option value="">Sélectionner un secteur</option>
                                @foreach ($sectors as $code => $name)
                                    <option value="{{ $code }}" @selected(old('sector_code', $item->sector_code) === $code)>{{ $name }} · {{ $code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label for="type-code" class="ui-label">Type de matériel <span class="font-normal text-muted">(facultatif)</span></label>
                            <select id="type-code" name="type_code" class="ui-input" x-model="type">
                                <option value="">Sans type matériel</option>
                                @foreach ($types as $code => $name)
                                    <option value="{{ $code }}" @selected(old('type_code', $item->type_code) === $code)>{{ $name }} · {{ $code }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="rounded-xl bg-brand-700 px-4 py-3 text-white">
                            <p class="text-xs font-semibold">Code individuel</p>
                            <p class="mt-1 font-mono text-xl font-semibold" aria-live="polite"
                                x-text="sector && quantity === '1' ? sector + type + '-' + suffix : '—'">{{ $item->code() ?? '—' }}</p>
                            @unless ($item->exists)
                                <p class="mt-1 text-xs">Le numéro est attribué à l’enregistrement.</p>
                            @endunless
                        </div>
                    </div>
                </section>
                <section class="ui-card">
                    <div class="ui-section-head flex items-center gap-2">
                        <x-ui.icon name="archive" class="size-5 text-brand-800" /> <h2 class="text-base">Informations du matériel</h2>
                    </div>
                    <div class="grid gap-4 p-4 sm:grid-cols-2 sm:p-6">
                        <div class="sm:col-span-2">
                            <label class="ui-label" for="designation">Désignation</label>
                            <input id="designation" name="designation" class="ui-input" maxlength="255" value="{{ old('designation', $item->designation) }}" required>
                        </div>
                        <div>
                            <label class="ui-label" for="inventory-scope">Périmètre d’inventaire</label>
                            <select id="inventory-scope" name="scope" class="ui-input">
                                <option value="">Déterminer automatiquement</option>
                                @foreach (\App\Enums\InventoryScope::cases() as $option)
                                    <option value="{{ $option->value }}" @selected(old('scope', $item->scope?->value) === $option->value)>{{ $option->label() }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="ui-label" for="category">Catégorie</label>
                            <input id="category" name="category" class="ui-input" list="inventory-categories" maxlength="100" value="{{ old('category', $item->category) }}" required>
                            <datalist id="inventory-categories">
                                @foreach ($categories as $category)<option value="{{ $category }}">@endforeach
                            </datalist>
                        </div>
                        <div>
                            <label class="ui-label" for="subcategory">Sous-catégorie</label>
                            <input id="subcategory" name="subcategory" class="ui-input" maxlength="100" value="{{ old('subcategory', $item->subcategory) }}">
                        </div>
                        @if ($reviewQuantity)
                            <div>
                                <label class="ui-label" for="quantity">Présence du matériel</label>
                                <select id="quantity" name="quantity" class="ui-input" x-model="quantity">
                                    <option value="" @selected(old('quantity', $item->quantity) === null)>À vérifier</option>
                                    <option value="0" @selected((string) old('quantity', $item->quantity) === '0')>Aucun appareil</option>
                                    <option value="1" @selected((string) old('quantity', $item->quantity) === '1')>1 appareil confirmé</option>
                                </select>
                            </div>
                        @endif
                        <div>
                            <label class="ui-label" for="condition">État</label>
                            <select id="condition" name="condition" class="ui-input">
                                <option value="">Non renseigné</option>
                                @foreach ($conditions as $condition)
                                    <option value="{{ $condition }}" @selected(old('condition', $item->condition) === $condition)>{{ $condition }}</option>
                                @endforeach
                            </select>
                        </div>
                        @foreach (['custodian' => 'Responsable', 'brand_model' => 'Marque / modèle', 'serial_number' => 'N° de série', 'registration' => 'Immatriculation'] as $name => $label)
                            <div class="min-w-0">
                                <label class="ui-label" for="{{ $name }}">{{ $label }}</label>
                                <input id="{{ $name }}" name="{{ $name }}" class="ui-input" maxlength="255" value="{{ old($name, $item->$name) }}">
                            </div>
                        @endforeach
                        <div class="sm:col-span-2">
                            <label class="ui-label" for="notes">Observations</label>
                            <textarea id="notes" name="notes" class="ui-input" rows="4" maxlength="10000">{{ old('notes', $item->notes) }}</textarea>
                        </div>
                    </div>
                </section>
            </div>

            <div class="flex flex-wrap justify-end gap-2">
                <a href="{{ $item->exists ? route('inventory.show', $item) : route('inventory.index') }}"
                    class="ui-button ui-button-secondary">Annuler</a>
                <button type="submit" class="ui-button ui-button-primary">
                    <x-ui.icon name="check" class="size-4" /> {{ $item->exists ? 'Enregistrer les modifications' : 'Ajouter à l’inventaire' }}
                </button>
            </div>
        </form>
    </div>
@endsection
