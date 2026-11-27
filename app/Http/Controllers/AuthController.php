<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Document;
use App\Models\DocumentFile;
use App\Models\History;

class AuthController extends Controller
{
    // Affiche le formulaire de connexion
    public function showLoginForm()
    {
        return Auth::check() ? redirect()->route('menu') : view('welcome');
    }

    // Gère la connexion
    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        if (Auth::attempt($request->only('email', 'password'), $request->boolean('remember'))) {
            $request->session()->regenerate();
            return redirect()->route('menu');
        }

        return back()->withErrors([
            'email' => 'Les informations de connexion ne sont pas valides.',
        ])->withInput($request->only('email', 'remember'));
    }
    public function dashboard()
    {
        $user = auth()->user();
        $global = in_array($user->role, ['admin', 'pca', 'vise', 'directeurexecutif'], true);
        $folders = Document::query()->when(! $global, fn ($query) => $query->where('id_creator', $user->id));
        $totalFolders = (clone $folders)->count();
        $archivedFolders = $folders->where('status', Document::STATUS_ARCHIVED)->count();
        $totalFiles = DocumentFile::query()->when(! $global, fn ($query) => $query->visibleInLibrary($user))->count();
        $recentActions = History::with(['user', 'document'])
            ->when(! $global, fn ($query) => $query->where('id_user', $user->id))
            ->latest('action_date')->limit(10)->get();

        return view('dashboard.index', compact(
            'totalFolders',
            'totalFiles',
            'archivedFolders',
            'recentActions'
        ));
    }
    
    

    // Déconnexion
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
