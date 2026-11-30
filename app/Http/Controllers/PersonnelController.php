<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\DocumentRh;
use App\Models\Service;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class PersonnelController extends Controller
{
    /**
     * Afficher la liste de tous les utilisateurs
     */
    public function index(Request $request)
    {
        // Vérifier les permissions pour l'accès à cette page
        $currentUser = Auth::user();
        if (!in_array($currentUser->permissionrh, ['rh', 'valideur'])) {
            return redirect()->route('dashboardrh')->with('error', 'Vous n\'avez pas les permissions nécessaires.');
        }

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:100'],
            'service' => ['nullable', 'integer', Rule::exists('services', 'id')],
            'status' => ['nullable', Rule::in(['actif', 'inactif'])],
        ]);

        $query = User::query()->with('service')->orderBy('nom')->orderBy('id');

        if (filled($filters['q'] ?? null)) {
            $term = $filters['q'];
            $query->where(function ($query) use ($term) {
                foreach (['nom', 'email', 'matricule', 'fonction', 'numcnps'] as $field) {
                    $query->orWhereLike($field, '%'.$term.'%');
                }
            });
        }

        $query->when($filters['service'] ?? null, fn ($query, $service) => $query->where('id_service', $service));
        $query->when($filters['status'] ?? null, fn ($query, $status) => $query->where('status', $status));
        $users = $query->paginate(24)->withQueryString();
        $services = Service::query()->orderBy('nom')->get(['id', 'nom']);
        $total = User::query()->count();
        $active = User::query()->where('status', 'actif')->count();
        $serviceCount = User::query()->whereNotNull('id_service')->distinct()->count('id_service');

        return view('Personnel.index', compact('users', 'services', 'filters', 'total', 'active', 'serviceCount'));
    }

    /**
     * Afficher les détails d'un utilisateur spécifique
     */
    public function show($id)
    {
        // Vérifier les permissions
        $currentUser = Auth::user();
        if (!in_array($currentUser->permissionrh, ['rh', 'valideur']) && $currentUser->id != $id) {
            return redirect()->route('dashboardrh')->with('error', 'Vous n\'avez pas les permissions nécessaires.');
        }

        // Récupérer l'utilisateur avec ses relations
        $user = User::with([
            'service',
            'attestationsTravail',
            'certificatsTravail',
            'AttestationStages',
            'demandesAbsences',
            'demandesDepartConges',
            'autorisationsAbsences'
        ])->findOrFail($id);

        // Récupérer les documents RH associés à cet utilisateur
        $documents = DocumentRh::with(['categorie', 'sousCategorie'])
            ->latest()
            ->where('user_id', $id)
            ->get();

        return view('Personnel.show', compact('user', 'documents'));
    }

    /**
     * Afficher le formulaire de modification d'un utilisateur
     */
    public function edit($id)
    {
        // Vérifier les permissions
        $currentUser = Auth::user();
        if (!in_array($currentUser->permissionrh, ['rh', 'valideur'])) {
            if ((int) $currentUser->id === (int) $id) {
                return redirect()->route('profile.edit');
            }

            return redirect()->route('dashboardrh')->with('error', 'Vous n\'avez pas les permissions nécessaires.');
        }

        $user = User::findOrFail($id);
        $services = Service::all();
        
        return view('Personnel.edit', compact('user', 'services'));
    }

    /**
     * Mettre à jour un utilisateur
     */
    public function update(Request $request, $id)
    {
        // Vérifier les permissions
        $currentUser = Auth::user();
        if (!in_array($currentUser->permissionrh, ['rh', 'valideur'])) {
            return redirect()->route('dashboardrh')->with('error', 'Vous n\'avez pas les permissions nécessaires.');
        }

        $user = User::findOrFail($id);

        // Valider les données
        $validated = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,'.$id,
            'role' => 'required|string',
            'permissionrh' => 'required|string',
            'fonction' => 'required|string',
            'matricule' => 'required|string|unique:users,matricule,'.$id,
            'numcnps' => 'nullable|string',
            'id_service' => 'required|exists:services,id',
            'is_validator' => 'boolean',
            'status' => 'required|string',
        ]);

        // Gérer le mot de passe s'il est fourni
        if ($request->filled('password')) {
            $validated['password'] = Hash::make($request->password);
        }

        // Gérer l'upload de photo si présent
        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo si elle existe
            if ($user->file_url && file_exists(public_path($user->file_url))) {
                unlink(public_path($user->file_url));
            }
            
            $photo = $request->file('photo');
            $filename = time() . '.' . $photo->getClientOriginalExtension();
            $photo->move(public_path('uploads/users'), $filename);
            $validated['file_url'] = 'uploads/users/' . $filename;
        }

        // Mettre à jour l'utilisateur
        $user->update($validated);

        return redirect()->route('personnel.show', $user->id)
            ->with('success', 'Utilisateur mis à jour avec succès.');
    }

}
