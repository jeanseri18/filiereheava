@extends('layouts.apprh')

@section('title', 'Modifier le dossier')

@section('content')
<div class="ui-form-page">
    <x-ui.page-heading title="Modifier le dossier" :back-href="route('personnel.index')" back-label="Personnel" />

    @if($errors->any())
        <div class="ui-alert ui-alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="ui-card">
        <div class="ui-section-head">
            <h5 class="font-semibold mb-0">Formulaire de modification</h5>
        </div>
        <div class="ui-pane">
            <form action="{{ route('personnel.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="ui-grid">
                    <!-- Informations principales -->
                    <div class="md:col-span-6">
                        <h4 class="mb-3">Informations personnelles</h4>

                        <div class="mb-3">
                            <label for="nom" class="ui-label">Nom complet <span class="text-red-700">*</span></label>
                            <input type="text" class="ui-input @error('nom') border-red-500 @enderror" id="nom" name="nom" value="{{ old('nom', $user->nom) }}" required>
                            @error('nom')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="email" class="ui-label">Email <span class="text-red-700">*</span></label>
                            <input type="email" class="ui-input @error('email') border-red-500 @enderror" id="email" name="email" value="{{ old('email', $user->email) }}" required>
                            @error('email')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="password" class="ui-label">Mot de passe</label>
                            <input type="password" class="ui-input @error('password') border-red-500 @enderror" id="password" name="password">
                            @error('password')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                            <small class="mt-1 text-sm text-slate-600">Laissez vide pour conserver le mot de passe actuel.</small>
                        </div>

                        <div class="mb-3">
                            <label for="fonction" class="ui-label">Fonction <span class="text-red-700">*</span></label>
                            <input type="text" class="ui-input @error('fonction') border-red-500 @enderror" id="fonction" name="fonction" value="{{ old('fonction', $user->fonction) }}" required>
                            @error('fonction')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="matricule" class="ui-label">Matricule <span class="text-red-700">*</span></label>
                            <input type="text" class="ui-input @error('matricule') border-red-500 @enderror" id="matricule" name="matricule" value="{{ old('matricule', $user->matricule) }}" required>
                            @error('matricule')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="numcnps" class="ui-label">Numéro CNPS</label>
                            <input type="text" class="ui-input @error('numcnps') border-red-500 @enderror" id="numcnps" name="numcnps" value="{{ old('numcnps', $user->numcnps) }}">
                            @error('numcnps')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <!-- Autorisations et paramètres -->
                    <div class="md:col-span-6">
                        <h4 class="mb-3">Autorisations et paramètres</h4>

                        <div class="mb-3">
                            <label for="role" class="ui-label">Rôle <span class="text-red-700">*</span></label>
                            <select class="ui-input @error('role') border-red-500 @enderror" id="role" name="role" required>
                                <option value="">Sélectionner un rôle</option>
                                <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
                                <option value="pca" {{ old('role', $user->role) == 'pca' ? 'selected' : '' }}>PCA</option>
                                <option value="vise" {{ old('role', $user->role) == 'vise' ? 'selected' : '' }}>Vise President</option>
                                <option value="directeurexecutif" {{ old('role', $user->role) == 'directeurexecutif' ? 'selected' : '' }}>Directeur Executif</option>
                                <option value="manager" {{ old('role', $user->role) == 'manager' ? 'selected' : '' }}>Manager</option>
                                <option value="secretariat" {{ old('role', $user->role) == 'secretariat' ? 'selected' : '' }}>Secrétariat</option>
                                <option value="user" {{ old('role', $user->role) == 'employe' ? 'selected' : '' }}>Employé</option>
                                <option value="stagiaire" {{ old('role', $user->role) == 'stagiaire' ? 'selected' : '' }}>Stagiaire</option>
                            </select>
                            @error('role')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="permissionrh" class="ui-label">Permission RH <span class="text-red-700">*</span></label>
                            <select class="ui-input @error('permissionrh') border-red-500 @enderror" id="permissionrh" name="permissionrh" required>
                                <option value="">Sélectionner une permission</option>
                                <option value="rh" {{ old('permissionrh', $user->permissionrh) == 'rh' ? 'selected' : '' }}>RH</option>
                                <option value="valideur" {{ old('permissionrh', $user->permissionrh) == 'valideur' ? 'selected' : '' }}>Valideur</option>
                                <option value="superieur" {{ old('permissionrh', $user->permissionrh) == 'superieur' ? 'selected' : '' }}>Supérieur</option>
                                <option value="demandeur" {{ old('permissionrh', $user->permissionrh) == 'demandeur' ? 'selected' : '' }}>Demandeur</option>
                            </select>
                            @error('permissionrh')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="id_service" class="ui-label">Service <span class="text-red-700">*</span></label>
                            <select class="ui-input @error('id_service') border-red-500 @enderror" id="id_service" name="id_service" required>
                                <option value="">Sélectionner un service</option>
                                @foreach($services as $service)
                                    <option value="{{ $service->id }}" {{ old('id_service', $user->id_service) == $service->id ? 'selected' : '' }}>
                                        {{ $service->nom_service }}
                                    </option>
                                @endforeach
                            </select>
                            @error('id_service')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="is_validator" class="ui-label">Statut de validateur</label>
                            <div class="flex items-center gap-2">
                                <input type="checkbox" class="size-4 accent-brand-600 @error('is_validator') border-red-500 @enderror" id="is_validator" name="is_validator" value="1" {{ old('is_validator', $user->is_validator) ? 'checked' : '' }}>
                                <label class="text-sm" for="is_validator">Est validateur</label>
                            </div>
                            @error('is_validator')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                            <small class="mt-1 text-sm text-slate-600">Cochez cette case si l'employé peut valider des demandes.</small>
                        </div>

                        <div class="mb-3">
                            <label for="status" class="ui-label">Statut <span class="text-red-700">*</span></label>
                            <select class="ui-input @error('status') border-red-500 @enderror" id="status" name="status" required>
                                <option value="actif" {{ old('status', $user->status) == 'actif' ? 'selected' : '' }}>Actif</option>
                                <option value="inactif" {{ old('status', $user->status) == 'inactif' ? 'selected' : '' }}>Inactif</option>
                            </select>
                            @error('status')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="photo" class="ui-label">Photo</label>
                            @if($user->file_url)
                                <div class="mb-2">
                                    <img src="{{ asset($user->file_url) }}" alt="Photo actuelle" class="rounded-xl border border-slate-200 p-1" style="max-height: 100px;">
                                    <small class="text-slate-600 block">Photo actuelle</small>
                                </div>
                            @endif
                            <input type="file" class="ui-input @error('photo') border-red-500 @enderror" id="photo" name="photo" accept="image/*">
                            @error('photo')
                                <div class="mt-1 text-sm text-red-700">{{ $message }}</div>
                            @enderror
                            <small class="mt-1 text-sm text-slate-600">Laissez vide pour conserver la photo actuelle. Formats acceptés: JPG, PNG, GIF. Taille max: 2MB.</small>
                        </div>
                    </div>
                </div>

                <div class="ui-grid mt-4">
                    <div class="col-span-full text-center">
                        <button type="submit" class="ui-button ui-button-primary">
                            <x-ui.icon name="check" class="inline size-4" /> Enregistrer les modifications
                        </button>
                        <a href="{{ route('personnel.show', $user->id) }}" class="ui-button ui-button-secondary">
                            <x-ui.icon name="close" class="inline size-4" /> Annuler
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>


@endsection
