@extends('layouts.app')
@section('title', 'Mon profil')

@section('content')
    @php($photo = $user->profilePhotoUrl())

    <div class="ui-page mx-auto max-w-6xl">
        <x-ui.page-heading title="Mon profil" />
        <x-ui.feedback />

        <section aria-labelledby="employee-name" class="overflow-hidden rounded-2xl bg-linear-to-br from-brand-900 via-brand-800 to-brand-700 text-white">
            <form action="{{ route('profile.updatePhoto') }}" method="POST" enctype="multipart/form-data"
                x-data="profilePhoto" x-on:submit="saving = true"
                class="flex flex-col gap-6 p-5 sm:p-7 lg:gap-8 xl:flex-row xl:items-center xl:justify-between">
                @csrf
                <x-ui.profile-identity :employee="$user" :photo="$photo">
                    <x-slot:preview>
                        <img x-cloak x-show="preview" x-bind:src="preview || null" alt="Aperçu de la nouvelle photo"
                            class="absolute inset-0 size-full object-cover">
                    </x-slot:preview>
                </x-ui.profile-identity>

                <div class="min-w-0 shrink-0 space-y-2 xl:w-69">
                    <div class="flex flex-wrap items-center gap-2">
                        <div class="relative" x-bind:hidden="Boolean(preview)">
                            <input id="profile-photo" type="file" name="photo" accept="image/jpeg,image/png,image/webp"
                                aria-describedby="profile-photo-help profile-photo-error" x-on:change="select($el)"
                                x-ref="input" class="peer sr-only" required>
                            <label for="profile-photo"
                                class="ui-button cursor-pointer bg-white text-brand-950 hover:bg-brand-50 peer-focus-visible:outline-2 peer-focus-visible:outline-offset-2 peer-focus-visible:outline-white">
                                <x-ui.icon name="edit" class="size-4" /> {{ $photo ? 'Changer la photo' : 'Ajouter une photo' }}
                            </label>
                        </div>
                        <button x-cloak x-bind:hidden="! preview" x-ref="save" x-bind:disabled="saving" type="submit"
                            class="ui-button border-white/70 text-white hover:bg-white/15">Enregistrer la photo</button>
                        <button x-cloak x-bind:hidden="! preview" x-bind:disabled="saving" x-on:click="reset()" type="button"
                            class="ui-button text-white hover:bg-white/15">Annuler</button>
                        <noscript><button type="submit" class="ui-button border-white/70 text-white">Enregistrer la photo</button></noscript>
                    </div>
                    <p id="profile-photo-help" class="text-xs text-white">JPG, PNG ou WebP, 2 Mo maximum.</p>
                    <p id="profile-photo-error" role="status" class="text-sm font-medium text-white" x-cloak x-show="error" x-text="error"></p>
                </div>
            </form>
        </section>

        <div class="grid items-start gap-5 lg:grid-cols-[minmax(0,3fr)_minmax(0,2fr)]">
            <div class="grid min-w-0 gap-5">
                @include('users.profile.professional', ['employee' => $user])

                <section class="ui-card" aria-labelledby="account-info">
                    <div class="ui-section-head flex items-center gap-2.5">
                        <x-ui.icon name="person" class="size-5 text-brand-800" />
                        <h2 id="account-info" class="text-base">Informations du compte</h2>
                    </div>
                    <form action="{{ route('profile.update') }}" method="POST" class="ui-pane">
                        @csrf
                        @method('PUT')
                        <div>
                            <label for="full_name" class="ui-label">Nom complet</label>
                            <input type="text" id="full_name" name="full_name" autocomplete="name" class="ui-input"
                                value="{{ old('full_name', $user->nom) }}" maxlength="255" required @if ($errors->has('full_name')) aria-invalid="true" @endif>
                        </div>
                        <div class="ui-form-actions">
                            <button type="submit" class="ui-button ui-button-primary">Enregistrer le nom</button>
                        </div>
                    </form>
                </section>
            </div>

            <div class="grid min-w-0 gap-5">
                @include('users.profile.access', ['employee' => $user])

                <section class="ui-card" aria-labelledby="account-password">
                    <div class="ui-section-head flex items-center gap-2.5">
                        <x-ui.icon name="lock" class="size-5 text-brand-800" />
                        <h2 id="account-password" class="text-base">Mot de passe</h2>
                    </div>
                    <form action="{{ route('profile.updatePassword') }}" method="POST" class="ui-pane">
                        @csrf
                        @method('PUT')
                        @foreach ([
                            ['current_password', 'Mot de passe actuel', 'current-password', 'le mot de passe actuel'],
                            ['password', 'Nouveau mot de passe', 'new-password', 'le nouveau mot de passe'],
                            ['password_confirmation', 'Confirmer le nouveau mot de passe', 'new-password', 'la confirmation du mot de passe'],
                        ] as [$field, $label, $autocomplete, $toggleLabel])
                            <div x-data="{ visible: false }">
                                <label for="{{ $field }}" class="ui-label">{{ $label }}</label>
                                <div class="relative">
                                    <input type="password" x-bind:type="visible ? 'text' : 'password'" id="{{ $field }}" name="{{ $field }}"
                                        autocomplete="{{ $autocomplete }}" class="ui-input pr-12" required
                                        @if ($errors->has($field)) aria-invalid="true" @endif>
                                    <button type="button" x-cloak x-on:click="visible = ! visible" x-bind:aria-pressed="visible"
                                        aria-label="Afficher {{ $toggleLabel }}" aria-controls="{{ $field }}"
                                        class="absolute inset-y-0 right-0 grid w-11 place-items-center rounded-r-lg text-muted hover:text-ink">
                                        <span x-show="! visible"><x-ui.icon name="eye" class="size-4" /></span>
                                        <span x-show="visible"><x-ui.icon name="eye-off" class="size-4" /></span>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                        <div class="ui-form-actions">
                            <button type="submit" class="ui-button ui-button-primary">Modifier le mot de passe</button>
                        </div>
                    </form>
                </section>
            </div>
        </div>
    </div>
@endsection
