<?php

namespace App\Http\Controllers;

use App\Enums\DocumentLabelCategory;
use App\Http\Requests\SaveDocumentFileRequest;
use App\Models\Document;
use App\Models\DocumentFile;
use App\Models\ShareGroup;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DocumentFileController extends Controller
{
    public function create(Request $request)
    {
        $file = new DocumentFile;

        return $this->form($request, $file);
    }

    public function store(SaveDocumentFileRequest $request)
    {
        $data = $request->validated();
        $upload = array_values($request->file('files'))[0];
        $file = null;

        try {
            DB::transaction(function () use ($request, $data, $upload, &$file) {
                $folder = $this->destination($data['document_id'] ?? null);
                $file = DocumentFile::storeUpload($upload);
                $file->fill(Arr::only($data, DocumentLabelCategory::fields()) + [
                    'document_id' => $folder?->id,
                    'id_creator' => $folder?->id_creator ?? $request->user()->id,
                ])->save();
                $this->saveSharing($file, $data);
            });
        } catch (Throwable $exception) {
            if ($file) {
                Storage::disk('local')->delete($file->path);
            }

            throw $exception;
        }

        return redirect()->route('documents.files.detail', $file)->with('success', 'Fichier ajouté.');
    }

    public function show(DocumentFile $file)
    {
        Gate::authorize('view', $file);
        $file->loadMissing(['document.creator', 'creator']);

        return view('documents.file-detail', compact('file'));
    }

    public function content(Request $request, DocumentFile $file)
    {
        Gate::authorize('view', $file);

        return $file->content($request->boolean('download'));
    }

    public function edit(Request $request, DocumentFile $file)
    {
        Gate::authorize('update', $file);

        return $this->form($request, $file);
    }

    public function update(SaveDocumentFileRequest $request, DocumentFile $file)
    {
        $data = $request->validated();
        $destinationId = array_key_exists('document_id', $data) ? $data['document_id'] : $file->document_id;

        DB::transaction(function () use ($file, $data, $destinationId) {
            // Follow folder deletion's lock order before changing the membership.
            $folderIds = array_filter([$file->document_id, $destinationId]);
            $folders = Document::query()->whereKey($folderIds)->orderBy('id')->lockForUpdate()->get()->keyBy('id');
            $current = DocumentFile::query()->lockForUpdate()->findOrFail($file->id);
            abort_if($current->document_id !== $file->document_id, 409, 'Le dossier du fichier a changé. Recharge la page.');

            $source = $folders->get($current->document_id);
            $current->setRelation('document', $source);
            Gate::authorize('update', $current);

            $destination = $folders->get($destinationId);
            if ($destinationId !== null) {
                abort_unless($destination, 404);
                Gate::authorize('update', $destination);
            }

            $current->update(Arr::only($data, DocumentLabelCategory::fields()) + [
                'document_id' => $destination?->id,
                'id_creator' => $destination?->id_creator ?? $source?->id_creator ?? $current->id_creator,
            ]);
            $this->saveSharing($current, $data);
        });

        return redirect()->route('documents.files.detail', $file)->with('success', 'Fichier mis à jour.');
    }

    public function destroy(DocumentFile $file)
    {
        Gate::authorize('delete', $file);

        $removed = DB::transaction(function () use ($file) {
            $current = DocumentFile::query()->lockForUpdate()->findOrFail($file->id);
            $current->delete();

            return $current;
        });

        $redirect = $removed->document_id === null
            ? redirect()->route('documents.files.index')
            : redirect()->route('documents.show', $removed->document_id);

        if (! Storage::disk('local')->delete($removed->path)) {
            return $redirect->with('error', 'Le fichier a été retiré de l’archivage. Son effacement du stockage a échoué.');
        }

        return $redirect->with('success', 'Fichier supprimé.');
    }

    private function form(Request $request, DocumentFile $file)
    {
        $user = $request->user();
        $folders = Document::query()->when($user->role !== 'admin', fn ($query) => $query->where('id_creator', $user->id))
            ->orderBy('nom')->orderBy('id')->get(['id', 'nom']);
        $labelOptions = $file->labelOptions();
        $preferred = $request->integer('dossier');
        $selectedFolder = $file->exists ? $file->document_id : $folders->firstWhere('id', $preferred)?->id;
        $users = User::query()->whereKeyNot($file->id_creator ?? $user->id)->orderBy('nom')->get(['id', 'nom']);
        $groups = ShareGroup::query()->orderBy('nom')->get(['id', 'nom']);

        return view('documents.create-file', compact('file', 'folders', 'labelOptions', 'selectedFolder', 'users', 'groups'));
    }

    private function saveSharing(DocumentFile $file, array $data): void
    {
        $mode = $file->document_id === null ? ($data['type_share'] ?? null) : 'privé';
        if ($mode === null) {
            return;
        }

        $file->update(['type_share' => $mode]);
        $file->sharedUsers()->sync($mode === 'privé' && $file->document_id === null ? ($data['users'] ?? []) : []);
        $file->sharedGroups()->sync($mode === 'groupe' ? $data['groups'] : []);
    }

    private function destination(?int $id): ?Document
    {
        if ($id === null) {
            return null;
        }

        $folder = Document::query()->lockForUpdate()->findOrFail($id);
        Gate::authorize('update', $folder);

        return $folder;
    }
}
