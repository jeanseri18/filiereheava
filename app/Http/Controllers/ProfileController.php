<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\Password;
use Throwable;

class ProfileController extends Controller
{
    public function edit(Request $request)
    {
        $user = $request->user()->load('service');

        return view('parametres.index', compact('user'));
    }

    public function update(Request $request)
    {
        $data = $request->validate([
            'full_name' => ['required', 'string', 'max:255'],
        ], [
            'full_name.required' => 'Saisissez votre nom complet.',
            'full_name.max' => 'Le nom complet doit comporter au maximum 255 caractères.',
        ]);

        $request->user()->update(['nom' => $data['full_name']]);

        return redirect()->route('profile.edit')->with('success', 'Nom mis à jour.');
    }

    public function updatePassword(Request $request)
    {
        $data = $request->validate([
            'current_password' => ['required', 'string', 'current_password'],
            'password' => ['required', 'confirmed', Password::defaults()],
        ], [
            'current_password.required' => 'Saisissez votre mot de passe actuel.',
            'current_password.current_password' => 'Le mot de passe actuel est incorrect.',
            'password.required' => 'Saisissez votre nouveau mot de passe.',
            'password.min' => 'Le nouveau mot de passe doit comporter au moins :min caractères.',
            'password.confirmed' => 'La confirmation du nouveau mot de passe ne correspond pas.',
        ]);

        $request->user()->update(['password' => Hash::make($data['password'])]);

        return redirect()->route('profile.edit')->with('success', 'Mot de passe modifié.');
    }

    public function updatePhoto(Request $request)
    {
        $request->validate([
            'photo' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'photo.required' => 'Sélectionnez une photo.',
            'photo.image' => 'Sélectionnez une image JPG, PNG ou WebP.',
            'photo.mimes' => 'Sélectionnez une image JPG, PNG ou WebP.',
            'photo.max' => 'La photo doit peser au maximum 2 Mo.',
        ]);

        $id = $request->user()->getKey();
        $disk = Storage::disk('public');
        $path = $disk->putFile('profile_photos', $request->file('photo'));

        if ($path === false) {
            return redirect()->route('profile.edit')->withErrors(['photo' => 'Impossible d’enregistrer la photo.']);
        }

        try {
            $previous = DB::transaction(function () use ($id, $path) {
                $user = User::query()->lockForUpdate()->findOrFail($id);
                $previous = $user->file_url;
                $user->update(['file_url' => $path]);

                return $previous;
            });
        } catch (Throwable $exception) {
            $disk->delete($path);

            throw $exception;
        }

        if ($previous && dirname($previous) === 'profile_photos') {
            $disk->delete($previous);
        }

        return redirect()->route('profile.edit')->with('success', 'Photo de profil enregistrée.');
    }
}
