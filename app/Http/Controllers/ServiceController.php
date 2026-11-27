<?php

namespace App\Http\Controllers;

use App\Models\Service;
use Illuminate\Http\Request;

class ServiceController extends Controller
{
    public function index()
    {
        $services = Service::all();
        return view('services.index', compact('services'));
    }

    public function create()
    {
        return view('services.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        Service::create($data);
        return redirect()->route('services.index')->with('success', 'Service ou département ajouté.');
    }

    public function edit(Service $service)
    {
        return view('services.edit', compact('service'));
    }

    public function update(Request $request, Service $service)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
        ]);

        $service->update($data);
        return redirect()->route('services.index')->with('success', 'Service ou département mis à jour.');
    }

    public function destroy(Service $service)
    {
        if ($service->users()->exists()) {
            return redirect()->route('services.index')->with('error', 'Des utilisateurs sont encore associés à ce service ou département.');
        }

        if ($service->labeledDocuments()->exists() || $service->labeledFiles()->exists()) {
            return redirect()->route('services.index')->with('error', 'Cette valeur est utilisée pour classer des dossiers ou des fichiers. Tu peux la désactiver dans Étiquettes.');
        }
    
        $service->delete();
        return redirect()->route('services.index')->with('success', 'Service ou département supprimé.');
    }
}
