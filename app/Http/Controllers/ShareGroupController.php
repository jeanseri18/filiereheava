<?php

namespace App\Http\Controllers;

use App\Models\ShareGroup;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ShareGroupController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $search = $request->validate(['search' => ['nullable', 'string', 'max:255']])['search'] ?? '';
        $global = in_array($user->role, ['admin', 'pca', 'vise', 'directeurexecutif'], true);
        $groups = ShareGroup::query()
            ->with(['members' => fn ($members) => $members->select(['users.id', 'users.nom', 'users.file_url'])->orderBy('users.nom')->limit(4)])
            ->withCount('members')
            ->when(! $global, fn (Builder $query) => $query->includesUser($user))
            ->when($search !== '', fn (Builder $query) => $query->where('nom', 'like', '%'.$search.'%'))
            ->orderBy('nom')->orderBy('id')->paginate(12)->withQueryString();

        return view('share_groups.index', compact('groups', 'search'));
    }

    public function create()
    {
        return view('share_groups.create');
    }

    public function store(Request $request)
    {
        $user = auth()->user(); // Utilisateur connecté

        $request->validate(['nom' => 'required|string|max:255']);
        ShareGroup::create([
            'nom' => $request->nom,
            'id_user' =>   $user->id
    ]);

        return redirect()->route('share_groups.index')->with('success', 'Groupe créé avec succès.');
    }

    public function show($id)
    {
        $group = ShareGroup::findOrFail($id);
        Gate::authorize('view', $group);
        $group->load([
            'creator',
            'members' => fn ($members) => $members->with('service')->orderBy('users.nom'),
        ]);
        $canManage = Gate::allows('update', $group);
        $users = $canManage
            ? User::query()->whereNotIn('id', $group->members->modelKeys())->orderBy('nom')->get(['id', 'nom'])
            : collect();

        return view('share_groups.show', compact('group', 'users', 'canManage'));
    }

    public function addMember(Request $request, $id)
    {
        $group = ShareGroup::findOrFail($id);
        Gate::authorize('update', $group);

        $data = $request->validate([
            'id_user' => ['required', 'integer', 'exists:users,id'],
        ], [
            'id_user.required' => 'Choisis un utilisateur à ajouter.',
            'id_user.exists' => 'Cet utilisateur est indisponible.',
        ]);
        $group->members()->syncWithoutDetaching([$data['id_user']]);

        return redirect()->route('share_groups.show', $group)->with('success', 'Membre ajouté au groupe.');
    }

    public function removeMember($groupId, $userId)
    {
        $group = ShareGroup::findOrFail($groupId);
        if ((int) auth()->id() !== (int) $userId) {
            Gate::authorize('update', $group);
        }
        $group->members()->detach($userId);

        $redirect = auth()->user()->can('view', $group) ? back() : redirect()->route('share_groups.index');

        return $redirect->with('success', 'Membre retiré du groupe.');
    }
}
