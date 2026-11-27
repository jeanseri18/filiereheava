<?php

namespace App\Http\Controllers;

class DocumentsController extends Controller
{


    public function index() {
        return redirect()->route('documents.index', request()->query());
    }
    public function courriers() {
        return redirect()->route('courriers.index');
    }

    public function partages() {
        return redirect()->route('documents.sharedWithMe', request()->query());
    }

    public function recherche() {
        return redirect()->route('documents.index', request()->query());
    }

    public function archives() {
        return redirect()->route('archives.index', request()->query());
    }

    public function historique() {
        return redirect()->route('histories.index');
    }

    public function utilisateur() {
        return redirect()->route('users.index');
    }

    public function ressourcesHumaines() {
        return redirect()->route('dashboardrh');
    }

    public function parametres() {
        return redirect()->route('profile.edit');
    }
}
