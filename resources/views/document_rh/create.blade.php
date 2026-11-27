@extends('layouts.apprh')
@section('title', 'Ajouter un document RH')

@section('content')
    <div class="ui-form-page max-w-3xl">
        <x-ui.page-heading title="Ajouter un document RH" :back-href="route('document_rh.index')" back-label="Documents du personnel" />
        <x-ui.feedback />

        <form action="{{ route('document_rh.store') }}" method="POST" enctype="multipart/form-data"
            class="ui-card space-y-5 p-5 sm:p-7" x-data="hrDocumentForm"
            data-category-url="{{ url('/get-sous-categories') }}" data-subcategory="{{ old('sous_categorie_id') }}">
            @csrf
            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <label for="categorie" class="ui-label">Catégorie</label>
                    <select name="categorie_id" id="categorie" class="ui-input" x-ref="category" x-on:change="load($event.target.value)">
                        <option value="">Sélectionner une catégorie</option>
                        @foreach ($categories as $categorie)
                            <option value="{{ $categorie->id }}" @selected((string) old('categorie_id') === (string) $categorie->id)>{{ $categorie->nom }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="sous_categorie" class="ui-label">Sous-catégorie</label>
                    <select name="sous_categorie_id" id="sous_categorie" class="ui-input" x-model="selected" :disabled="loading">
                        <option value="" x-text="loading ? 'Chargement…' : 'Sélectionner une sous-catégorie'">Sélectionner une sous-catégorie</option>
                        <template x-for="option in subcategories" :key="option.id">
                            <option :value="option.id" x-text="option.nom"></option>
                        </template>
                    </select>
                    <p role="alert" x-cloak x-show="categoryError" x-text="categoryError" class="mt-1 text-xs text-red-700"></p>
                </div>
            </div>

            <div>
                <label for="nom_document" class="ui-label">Nom du document</label>
                <input name="nom_document" id="nom_document" class="ui-input" value="{{ old('nom_document') }}" required>
            </div>

            <div>
                <label for="file_url" class="ui-label">Fichier</label>
                <input type="file" name="file_url" id="file_url" class="ui-input" x-on:change="selectFile($event.target.files[0])" required>
                <a x-cloak x-show="fileUrl" :href="fileUrl" :download="canPreview ? null : fileName" target="_blank" rel="noopener"
                    class="mt-2 inline-flex items-center gap-1.5 text-sm font-medium text-brand-800 hover:underline">
                    <x-ui.icon name="eye" class="size-4" />
                    <span x-text="canPreview ? 'Voir le fichier' : 'Télécharger le fichier'"></span>
                </a>
            </div>

            @if (in_array(auth()->user()->permissionrh, ['rh', 'valideur'], true))
                <div>
                    <label for="user_id" class="ui-label">Membre du personnel</label>
                    <select name="user_id" id="user_id" class="ui-input" required>
                        <option value="">Sélectionner un utilisateur</option>
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}" @selected((string) old('user_id') === (string) $user->id)>{{ $user->nom }}</option>
                        @endforeach
                    </select>
                </div>
            @else
                <div>
                    <label for="user_id" class="ui-label">Membre du personnel</label>
                    <select name="user_id" id="user_id" class="ui-input" required>
                        <option value="{{ auth()->id() }}">{{ auth()->user()->nom }}</option>
                    </select>
                </div>
            @endif

            <div class="ui-form-actions">
                <a href="{{ route('document_rh.index') }}" class="ui-button ui-button-secondary">Annuler</a>
                <button type="submit" class="ui-button ui-button-primary">Ajouter le document</button>
            </div>
        </form>
    </div>
@endsection
