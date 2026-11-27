<?php

namespace App\Http\Controllers;

use App\Enums\DocumentLabelCategory;
use App\Http\Requests\SaveDocumentRequest;
use App\Models\Document;
use App\Models\DocumentFile;
use App\Models\DocumentLabelValue;
use App\Models\ShareGroup;
use App\Models\User;
use App\Services\NotificationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Throwable;

class DocumentController extends Controller
{
    public function __construct(private readonly NotificationService $notificationService) {}

    public function index(Request $request)
    {
        return $this->listing($request, $this->ownedBy($request->user()));
    }

    public function files(Request $request)
    {
        return $this->listing($request, DocumentFile::query()->visibleInLibrary($request->user()), files: true);
    }

    public function sharedByMe(Request $request)
    {
        $user = $request->user();
        $query = $this->ownedBy($user)->whereHas('shares', function (Builder $query) use ($user) {
            $query->whereNotNull('id_group')->orWhere('id_user', '!=', $user->id);
        });

        return $this->listing($request, $query);
    }

    public function sharedWithMe(Request $request)
    {
        $user = $request->user();
        $query = Document::query()->where('id_creator', '!=', $user->id)->sharedWith($user);

        return $this->listing($request, $query);
    }

    public function unclassified(Request $request)
    {
        $user = $request->user();
        $query = ($user->role === 'admin' ? Document::query() : $this->ownedBy($user))->where(function (Builder $query) {
            $query->whereNull('label_year_id')->orWhereNull('label_type_id')->orWhereNull('label_service_id');
        });

        return $this->listing($request, $query);
    }

    public function create()
    {
        return view('documents.create', $this->formOptions());
    }

    public function store(SaveDocumentRequest $request)
    {
        $user = $request->user();
        $document = new Document([
            'id_creator' => $user->id,
            'type_doc' => 'document',
        ]);

        $this->saveDocument($document, $request->validated(), $this->uploads($request), $user);
        $this->notificationService->notifyDocumentCreation($document, $user);

        return redirect()->route('documents.show', $document)->with('success', 'Dossier créé.');
    }

    public function show(Document $document)
    {
        Gate::authorize('view', $document);

        $document->load(['files', 'creator', 'sharedUsers', 'sharedGroups', ...Document::labelRelations()]);
        $legacyAvailable = filled($document->file_url) && Storage::disk('public')->exists($document->file_url);

        return view('documents.show', compact('document', 'legacyAvailable'));
    }

    public function edit(Document $document)
    {
        Gate::authorize('update', $document);

        return view('documents.edit', ['document' => $document] + $this->formOptions($document));
    }

    public function update(SaveDocumentRequest $request, Document $document)
    {
        $this->saveDocument($document, $request->validated(), $this->uploads($request), $request->user());

        return redirect()->route('documents.show', $document)->with('success', 'Dossier mis à jour.');
    }

    public function addFiles(Request $request, Document $document)
    {
        Gate::authorize('update', $document);

        $request->validate([
            'files' => ['required', 'array'],
            'files.*' => ['required', ...SaveDocumentRequest::FILE_RULES],
        ], [
            'files.required' => 'Choisis au moins un fichier.',
            'files.*.mimes' => 'Ce format de fichier n’est pas pris en charge.',
        ]);

        $files = $request->file('files');
        $this->saveDocument($document, [], $files, $request->user());

        return redirect()->route('documents.show', $document)
            ->with('success', count($files) === 1 ? 'Fichier ajouté.' : 'Fichiers ajoutés.');
    }

    public function showFile(Request $request, Document $document, int $file)
    {
        Gate::authorize('view', $document);

        $file = $document->files()->findOrFail($file);

        return $file->content($request->boolean('download'));
    }

    public function legacyFile(Request $request, Document $document)
    {
        Gate::authorize('view', $document);

        abort_unless(filled($document->file_url), 404);
        $disk = Storage::disk('public');
        abort_unless($disk->exists($document->file_url), 404);

        return $this->fileResponse('public', $document->file_url, basename($document->file_url), $disk->mimeType($document->file_url) ?: null, $request->boolean('download'));
    }

    public function destroyLegacyFile(Document $document)
    {
        Gate::authorize('delete', DocumentFile::class);

        $path = DB::transaction(function () use ($document) {
            $folder = Document::query()->lockForUpdate()->findOrFail($document->id);
            abort_unless(filled($folder->file_url), 404);

            $path = $folder->file_url;
            $folder->update(['file_url' => null]);

            return $path;
        });

        $redirect = redirect()->route('documents.show', $document);
        $referencedElsewhere = Document::query()->where('file_url', $path)->exists();
        if (! $referencedElsewhere && ! Storage::disk('public')->delete($path)) {
            return $redirect->with('error', 'Le fichier a été retiré du dossier. Son effacement du stockage a échoué.');
        }

        return $redirect->with('success', 'Fichier supprimé du dossier.');
    }

    public function destroy(Document $document)
    {
        Gate::authorize('update', $document);

        $paths = DB::transaction(function () use ($document) {
            $document = Document::query()->lockForUpdate()->findOrFail($document->id);
            $paths = $document->files()->pluck('path')->all();
            $document->delete();

            return $paths;
        });

        Storage::disk('local')->delete($paths);

        return redirect()->route('documents.index')->with('success', 'Dossier supprimé.');
    }

    public function alldoc()
    {
        return $this->listing(request(), $this->ownedBy(request()->user()));
    }

    public function entrants()
    {
        return $this->listing(request(), $this->ownedBy(request()->user())->where('type_doc', 'courrier entrant'));
    }

    public function sortants()
    {
        return $this->listing(request(), $this->ownedBy(request()->user())->where('type_doc', 'courrier sortant'));
    }

    private function listing(Request $request, Builder $query, bool $files = false)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:255'],
            'labels' => ['sometimes', 'array:year,type,project,service,sector'],
            'labels.*' => ['array'],
            'labels.*.*' => ['integer', 'min:1'],
        ]);

        $search = $validated['search'] ?? '';
        $filters = $validated['labels'] ?? [];
        $results = $this->filterCatalog(clone $query, $search, $filters, $files);
        $relations = Document::labelRelations();
        if ($files) {
            $results->with(array_map(fn (string $relation) => 'document.'.$relation, $relations));
        } else {
            $results->with('creator')->withCount('files');
        }

        $documents = $results->with($relations)->latest('id')->paginate(10)->withQueryString();
        $resultsView = $files ? 'documents.file-results' : 'documents.results';
        $partial = $request->header('X-Document-Results') === '1';

        if ($partial && ! $request->wantsJson()) {
            return view($resultsView, compact('documents'));
        }

        $labelCounts = $this->catalogCounts($query, $search, $filters, $files);
        $totals = [
            'documents.index' => $request->routeIs('documents.index') ? $documents->total()
                : $this->filterCatalog($this->ownedBy($request->user()), $search, $filters, false)->count(),
            'documents.files.index' => $files ? $documents->total()
                : $this->filterCatalog(DocumentFile::query()->visibleInLibrary($request->user()), $search, $filters, true)->count(),
        ];

        if ($partial) {
            return response()->json([
                'html' => view($resultsView, compact('documents'))->render(),
                'labelCounts' => $labelCounts,
                'totals' => $totals,
            ]);
        }

        $labelOptions = collect(DocumentLabelCategory::cases())->mapWithKeys(fn (DocumentLabelCategory $category) => [
            $category->value => DocumentLabelValue::options($category, includeInactive: true),
        ]);

        return view('documents.index', compact('documents', 'files', 'search', 'filters', 'labelOptions', 'labelCounts', 'totals', 'resultsView'));
    }

    private function filterCatalog(Builder $query, string $search, array $filters, bool $files): Builder
    {
        if ($search !== '') {
            $query->where($files ? 'name' : 'nom', 'like', '%'.$search.'%');
        }

        foreach (DocumentLabelCategory::cases() as $category) {
            $values = $filters[$category->value] ?? [];
            if ($values !== []) {
                $column = $files ? DB::raw(DocumentFile::effectiveLabelSql($category)) : $category->field();
                $query->whereIn($column, array_map('intval', $values));
            }
        }

        return $query;
    }

    private function catalogCounts(Builder $query, string $search, array $filters, bool $files): array
    {
        $counts = [];
        foreach (DocumentLabelCategory::cases() as $category) {
            // Count alternative values within the same category against the other filters.
            $otherFilters = Arr::except($filters, [$category->value]);
            $column = $files ? DocumentFile::effectiveLabelSql($category) : $category->field();
            $counts[$category->value] = $this->filterCatalog(clone $query, $search, $otherFilters, $files)
                ->selectRaw("{$column} as label_id, count(*) as matching_count")
                ->groupBy('label_id')
                ->pluck('matching_count', 'label_id')
                ->map(fn ($count) => (int) $count)
                ->all();
        }

        return $counts;
    }

    private function ownedBy(User $user): Builder
    {
        return Document::query()->where('id_creator', $user->id);
    }

    private function formOptions(?Document $document = null): array
    {
        return [
            'users' => User::query()->orderBy('nom')->get(),
            'groups' => ShareGroup::query()->orderBy('nom')->get(),
            'labelOptions' => ($document ?? new Document)->labelOptions(),
        ];
    }

    private function uploads(Request $request): array
    {
        $files = $request->file('files', []);

        if ($request->hasFile('file_url')) {
            $files[] = $request->file('file_url');
        }

        return $files;
    }

    private function saveDocument(Document $document, array $data, array $uploads, User $actor): void
    {
        $paths = [];

        try {
            $recipients = DB::transaction(function () use ($document, $data, $uploads, &$paths) {
                // Serialize sharing and file changes for the same record.
                if ($document->exists) {
                    Document::query()->lockForUpdate()->findOrFail($document->id);
                }

                $recipients = [];
                if ($data !== []) {
                    $document->fill(Arr::except($data, ['files', 'file_url', 'users', 'groups']))->save();
                    $recipients = $this->syncShares($document, $data);
                }

                foreach ($uploads as $upload) {
                    $file = DocumentFile::storeUpload($upload);
                    $paths[] = $file->path;
                    $document->files()->save($file->fill(['id_creator' => $document->id_creator]));
                }

                return $recipients;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($paths);

            throw $exception;
        }

        foreach ($recipients as [$recipient, $type]) {
            $this->notificationService->notifyDocumentShared($document, $recipient, $actor, $type);
        }
    }

    private function syncShares(Document $document, array $data): array
    {
        $document->shares()->delete();
        $recipients = [];

        if ($document->type_share === 'privé') {
            foreach (User::query()->whereKey($data['users'] ?? [])->get() as $user) {
                $document->shares()->create(['id_user' => $user->id, 'type_share' => 'utilisateur']);
                $recipients[$user->id] = [$user, 'utilisateur'];
            }
        }

        if ($document->type_share === 'groupe') {
            foreach (ShareGroup::query()->whereKey($data['groups'] ?? [])->with('members')->get() as $group) {
                $document->shares()->create(['id_group' => $group->id, 'type_share' => 'groupe']);

                foreach ($group->members as $user) {
                    $document->shares()->create([
                        'id_group' => $group->id,
                        'id_user' => $user->id,
                        'type_share' => 'groupe',
                    ]);
                    $recipients[$user->id] = [$user, 'groupe'];
                }
            }
        }

        return $recipients;
    }

    private function fileResponse(string $disk, string $path, string $name, ?string $mime, bool $download)
    {
        $storage = Storage::disk($disk);
        abort_unless($storage->exists($path), 404);
        $inline = ! $download && in_array($mime, DocumentFile::INLINE_TYPES, true);

        return $storage->response($path, $name, [
            'Content-Type' => $mime ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], $inline ? 'inline' : 'attachment');
    }
}
