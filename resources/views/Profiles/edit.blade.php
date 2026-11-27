@extends('layouts.app')

@section('title', 'Profil Utilisateur')

@section('content')
<div class="ui-page">

    <div class="ui-grid">
        {{-- Section : Informations sur le compte --}}
        <!--div class="md:col-span-12">
            <div class="ui-card">
                <div class="mb-3">
                    <br><br>
                    {{-- Affichage de la photo de profil --}}
                    <div class="text-center">
                        <label for="profile_photo_input" class="inline-block cursor-pointer">
                            <img src="{{ asset('storage/' . $user->profile_photo) }}"
                                 alt="Photo de Profil"
                                 class="profile-photo rounded-full"
                                 id="profile-photo-img"
                                 style="width: 150px; height: 150px; object-fit: cover; border: 3px solid #ddd;">
                        </label>
                    </div>
                    <input type="file" class="ui-input mt-2 hidden" id="profile_photo_input" name="profile_photo"><br><br>
                </div>
            </div><br><br>
        </div-->

        {{-- Section : Informations utilisateur --}}
        <div class="md:col-span-6">
            <div class="ui-card">
                <div class="ui-section-head">
                    <h5>Informations sur le compte</h5>
                </div>
                <div class="ui-pane">
                    <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        {{-- Nom complet --}}
                        <div class="mb-3">
    <label for="full_name" class="ui-label">Nom et Prénom</label>
    <input type="text" class="ui-input" id="full_name" name="full_name" value="{{ old('full_name', $user->nom) }}" readonly>
</div>

{{-- Rôle --}}
<div class="mb-3">
    <label for="role" class="ui-label">Rôle</label>
    <select class="ui-input" id="role" name="role" required disabled>
        <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>Utilisateur</option>
        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrateur</option>
    </select>
</div>

{{-- Service --}}
<div class="mb-3">
    <label for="service" class="ui-label">Service</label>
    <select class="ui-input" id="service" name="service" required disabled>
        @foreach ($services as $service)
            <option value="{{ $service->id }}" {{ $user->service_id == $service->id ? 'selected' : '' }}>
                {{ $service->nom }}
            </option>
        @endforeach
    </select>
</div>

{{-- Direction --}}
<div class="mb-3">
    <label for="direction" class="ui-label">Direction</label>
    <select class="ui-input" id="direction" name="direction" required disabled>
        @foreach ($directions as $direction)
            <option value="{{ $direction->id }}" {{ $user->direction_id == $direction->id ? 'selected' : '' }}>
                {{ $direction->nom }}
            </option>
        @endforeach
    </select>
</div>

                        {{-- Bouton de validation --}}
                        <button type="submit" class="ui-button ui-button-primary">Enregistrer les informations</button>
                    </form>
                </div>
            </div>
        </div>

        {{-- Section : Modification du mot de passe --}}
        <div class="md:col-span-6">
            <div class="ui-card">
                <div class="ui-section-head">
                    <h5>Modification du mot de passe</h5>
                </div>
                <div class="ui-pane">
                    <form action="{{ route('profile.updatePassword') }}" method="POST">
                        @csrf
                        @method('PUT')

                        {{-- Mot de passe actuel --}}
                        <div class="mb-3">
                            <label for="current_password" class="ui-label">Mot de Passe Actuel</label>
                            <input type="password" class="ui-input" id="current_password" name="current_password" required>
                        </div>

                        {{-- Nouveau mot de passe --}}
                        <div class="mb-3">
                            <label for="password" class="ui-label">Nouveau Mot de Passe</label>
                            <input type="password" class="ui-input" id="password" name="password" required>
                        </div>

                        {{-- Confirmation du nouveau mot de passe --}}
                        <div class="mb-3">
                            <label for="password_confirmation" class="ui-label">Confirmer le Nouveau Mot de Passe</label>
                            <input type="password" class="ui-input" id="password_confirmation" name="password_confirmation" required>
                        </div>

                        {{-- Bouton de validation --}}
                        <button type="submit" class="ui-button ui-button-secondary">Modifier le mot de passe</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
