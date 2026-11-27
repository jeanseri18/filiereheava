<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index()
    {
        $users = User::with('service')->orderBy('nom')->orderBy('id')->get();
        return view('users.index', compact('users'));
    }

    public function create()
    {
        $services = Service::orderBy('nom')->get();
        return view('users.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->mergeIfMissing(['permissionrh' => $request->input('permission')]);
        $request->merge(['status' => match ($request->input('status')) {
            '1', 1 => 'actif',
            '0', 0 => 'inactif',
            default => $request->input('status'),
        }]);

        $data = $request->validate($this->rules() + [
            'password' => ['required', 'string', 'min:8'],
        ]);
        $data['password'] = Hash::make($data['password']);
        $data['is_validator'] = $request->boolean('is_validator');
        User::create($data);

        return redirect()->route('users.index')->with('success', 'Utilisateur ajouté avec succès.');
    }

    public function show(User $user)
    {
        $employee = $user->load('service');

        return view('users.show', compact('employee'));
    }

    public function edit(User $user)
    {
        $services = Service::orderBy('nom')->get();
        return view('users.edit', compact('user', 'services'));
    }

    public function update(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $data = $request->validate($this->rules($user));

        $data['is_validator'] = $request->boolean('is_validator');
        $user->update($data);
    
        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé avec succès.');
    }

    private function rules(?User $user = null): array
    {
        $uniqueEmail = Rule::unique('users');
        if ($user) {
            $uniqueEmail->ignore($user);
        }

        $professionalField = [$user ? 'nullable' : 'required', 'string', 'max:255'];

        return [
            'nom' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', $uniqueEmail],
            'role' => ['required', Rule::in(array_keys(User::ROLE_LABELS))],
            'permissionrh' => ['required', Rule::in(array_keys(User::HR_PERMISSION_LABELS))],
            'fonction' => $professionalField,
            'matricule' => $professionalField,
            'numcnps' => $professionalField,
            'id_service' => ['required', 'exists:services,id'],
            'is_validator' => ['boolean'],
            'status' => ['required', Rule::in(['actif', 'inactif'])],
        ];
    }
}

