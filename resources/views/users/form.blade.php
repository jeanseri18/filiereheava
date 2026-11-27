@php
    $editing = $user !== null;
    $back = $editing ? route('users.show', $user) : route('users.index');
@endphp

<div class="ui-form-page">
    <x-ui.page-heading :title="$editing ? 'Modifier le compte' : 'Ajouter un utilisateur'"
        :back-href="$back" :back-label="$editing ? 'Retour au profil' : 'Utilisateurs'" />
    <x-ui.feedback />

    <form method="POST" action="{{ $editing ? route('users.update', $user) : route('users.store') }}" class="space-y-4">
        @csrf
        @if ($editing)
            @method('PUT')
        @endif

        <section class="ui-card" aria-labelledby="user-identity">
            <div class="ui-section-head flex items-center gap-2">
                <x-ui.icon name="person" class="size-5 text-brand-800" />
                <h2 id="user-identity" class="text-base">Identité</h2>
            </div>
            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                @foreach ([['nom', 'Nom complet', 'text', 'name'], ['email', 'E-mail', 'email', 'email']] as [$field, $label, $type, $autocomplete])
                    <div>
                        <label for="{{ $field }}" class="ui-label">{{ $label }}</label>
                        <input type="{{ $type }}" name="{{ $field }}" id="{{ $field }}" class="ui-input"
                            value="{{ old($field, $user?->{$field}) }}" autocomplete="{{ $autocomplete }}" maxlength="255" required>
                    </div>
                @endforeach
                @unless ($editing)
                    <div>
                        <label for="password" class="ui-label">Mot de passe</label>
                        <input type="password" name="password" id="password" class="ui-input"
                            autocomplete="new-password" minlength="8" aria-describedby="password-help" required>
                        <p id="password-help" class="mt-1.5 text-xs text-muted">Au moins 8 caractères.</p>
                    </div>
                @endunless
            </div>
        </section>

        <section class="ui-card" aria-labelledby="user-employment">
            <div class="ui-section-head flex items-center gap-2">
                <x-ui.icon name="building" class="size-5 text-brand-800" />
                <h2 id="user-employment" class="text-base">Informations professionnelles</h2>
            </div>
            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                <div>
                    <label for="id_service" class="ui-label">Service ou département</label>
                    <select name="id_service" id="id_service" class="ui-input" required>
                        <option value="">Choisir</option>
                        @foreach ($services as $service)
                            <option value="{{ $service->id }}" @selected(old('id_service', $user?->id_service) == $service->id)>{{ $service->nom }}</option>
                        @endforeach
                    </select>
                </div>
                @foreach (['fonction' => 'Fonction', 'matricule' => 'Matricule', 'numcnps' => 'N° CNPS / N° de paie'] as $field => $label)
                    <div>
                        <label for="{{ $field }}" class="ui-label">{{ $label }}</label>
                        <input type="text" name="{{ $field }}" id="{{ $field }}" class="ui-input"
                            value="{{ old($field, $user?->{$field}) }}" maxlength="255" @required(! $editing)>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="ui-card" aria-labelledby="user-access">
            <div class="ui-section-head flex items-center gap-2">
                <x-ui.icon name="settings" class="size-5 text-brand-800" />
                <h2 id="user-access" class="text-base">Droits d’accès</h2>
            </div>
            <div class="grid gap-4 p-5 sm:grid-cols-2 sm:p-6">
                @foreach ([
                    ['role', 'Rôle', \App\Models\User::ROLE_LABELS],
                    ['permissionrh', 'Permission RH', \App\Models\User::HR_PERMISSION_LABELS],
                    ['status', 'Statut', ['actif' => 'Actif', 'inactif' => 'Inactif']],
                ] as [$field, $label, $choices])
                    <div>
                        <label for="{{ $field }}" class="ui-label">{{ $label }}</label>
                        <select name="{{ $field }}" id="{{ $field }}" class="ui-input" required>
                            <option value="">Choisir</option>
                            @foreach ($choices as $value => $caption)
                                <option value="{{ $value }}" @selected(old($field, $user?->{$field}) === $value)>{{ $caption }}</option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
                <label for="is_validator" class="flex items-center gap-2 self-end rounded-lg border border-line px-3 py-2.5 text-sm font-semibold">
                    <input type="hidden" name="is_validator" value="0">
                    <input type="checkbox" name="is_validator" id="is_validator" value="1" class="size-4"
                        @checked(old('is_validator', $user?->is_validator))>
                    Validateur
                </label>
            </div>
        </section>

        <div class="flex flex-wrap justify-end gap-2">
            <a href="{{ $back }}" class="ui-button ui-button-secondary">Annuler</a>
            <button type="submit" class="ui-button ui-button-primary">
                <x-ui.icon name="check" class="size-4" /> {{ $editing ? 'Enregistrer' : 'Créer le compte' }}
            </button>
        </div>
    </form>
</div>
