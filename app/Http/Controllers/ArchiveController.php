<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;
use App\Models\Archive;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;

class ArchiveController extends Controller
{
    public function index(Request $request)
    {
        $query = Document::query()->with('typeLabel')->withCount('files');
        $statuses = [Document::STATUS_AVAILABLE, Document::STATUS_ARCHIVED];

        if ($request->filled('nom')) {
            $query->where('nom', 'like', '%' . $request->input('nom') . '%');
        }

        if ($request->filled('type_share')) {
            $query->where('type_share', $request->input('type_share'));
        }
    
        if (in_array($request->input('status'), $statuses, true)) {
            $query->where('status', $request->input('status'));
        }
    
        $documents = $query->paginate(10);
    
        $typesShare = ['public', 'privé', 'groupe'];

        return view('archives.index', compact('documents', 'typesShare', 'statuses'));
    }
    
    public function unarchiveDocument($id)
    {
        DB::transaction(function () use ($id) {
            $document = Document::query()->lockForUpdate()->findOrFail($id);
            Gate::authorize('update', $document);

            if ($document->isArchived()) {
                $document->update(['status' => Document::STATUS_AVAILABLE]);
                Archive::query()->where('id_document', $document->id)->delete();
            }
        });

        return redirect()->route('archives.index')->with('success', 'Dossier désarchivé.');
    }
    
    public function archiveDocument($id)
    {
        DB::transaction(function () use ($id) {
            $document = Document::query()->lockForUpdate()->findOrFail($id);
            Gate::authorize('update', $document);

            if ($document->isArchived()) {
                return;
            }

            $document->update(['status' => Document::STATUS_ARCHIVED]);
            Archive::firstOrCreate(['id_document' => $document->id], [
                'archived_by' => auth()->id(),
                'archive_date' => now(),
            ]);
        });

        return redirect()->route('archives.index')->with('success', 'Dossier archivé.');
    }

    public function downloadDocument($id)
    {
        $document = Document::findOrFail($id);

        Gate::authorize('view', $document);

        if ($file = $document->files()->first()) {
            return redirect()->route('documents.files.show', ['document' => $document, 'file' => $file, 'download' => 1]);
        }

        if (filled($document->file_url)) {
            return redirect()->route('documents.files.legacy', ['document' => $document, 'download' => 1]);
        }

        return redirect()->route('archives.index')->with('error', 'Fichier introuvable.');
    }
}
