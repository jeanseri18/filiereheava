<?php

namespace App\Models;

use App\Enums\DocumentLabelCategory;
use App\Models\Concerns\HasDocumentLabels;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use RuntimeException;

class DocumentFile extends Model
{
    use HasDocumentLabels;

    public const INLINE_TYPES = ['application/pdf', 'image/png', 'image/jpeg'];

    public const SHARING_TYPES = ['public', 'privé', 'groupe'];

    private const REQUIRED_LABELS = ['label_year_id', 'label_type_id', 'label_service_id'];

    protected $fillable = [
        'document_id', 'id_creator', 'path', 'name', 'mime_type', 'size', 'type_share',
        'label_year_id', 'label_type_id', 'label_project_id', 'label_service_id', 'label_sector_id',
    ];

    protected $attributes = ['type_share' => 'privé'];

    public function document(): BelongsTo
    {
        return $this->belongsTo(Document::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'id_creator');
    }

    public function sharedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    public function sharedGroups(): BelongsToMany
    {
        return $this->belongsToMany(ShareGroup::class);
    }

    public function labelSource(): Model
    {
        if ($this->label_year_id === null && $this->label_type_id === null && $this->label_service_id === null) {
            return $this->document ?? $this;
        }

        return $this;
    }

    public static function effectiveLabelSql(DocumentLabelCategory $category): string
    {
        $field = $category->field();
        $missing = implode(' and ', array_map(fn (string $label) => 'document_files.'.$label.' is null', self::REQUIRED_LABELS));

        return "case when document_files.document_id is not null and {$missing}
            then (select folders.{$field} from documents as folders where folders.id = document_files.document_id)
            else document_files.{$field} end";
    }

    public function scopeVisibleInLibrary(Builder $query, User $user): Builder
    {
        if ($user->role === 'admin') {
            return $query;
        }

        return $query->where(function (Builder $query) use ($user) {
            $query->where(fn (Builder $query) => $query->accessibleIndependently($user))
                ->orWhereHas('document', function (Builder $query) use ($user) {
                    $query->where('id_creator', $user->id)->orWhere(fn (Builder $query) => $query->sharedWith($user));
                });
        });
    }

    public function scopeAccessibleIndependently(Builder $query, User $user): Builder
    {
        return $query->whereNull('document_id')->where(function (Builder $query) use ($user) {
            $query->where('id_creator', $user->id)->orWhere('type_share', 'public')
                ->orWhere(function (Builder $query) use ($user) {
                    $query->where('type_share', 'privé')->whereHas('sharedUsers', fn (Builder $query) => $query->whereKey($user->id));
                })
                ->orWhere(function (Builder $query) use ($user) {
                    $query->where('type_share', 'groupe')->whereHas('sharedGroups', fn (Builder $query) => $query->includesUser($user));
                });
        });
    }

    public static function storeUpload(UploadedFile $upload): self
    {
        $name = Str::limit(str_replace(["\r", "\n", "\0", '/', '\\'], '_', $upload->getClientOriginalName()), 255, '');
        $mime = $upload->getMimeType();
        $size = $upload->getSize();
        $path = $upload->store('document-files', ['disk' => 'local', 'visibility' => 'private']);

        if ($path === false) {
            throw new RuntimeException('Impossible d’enregistrer le fichier.');
        }

        return new self(['path' => $path, 'name' => $name, 'mime_type' => $mime, 'size' => $size]);
    }

    public function canPreview(): bool
    {
        return in_array($this->mime_type, self::INLINE_TYPES, true);
    }

    public function extension(): string
    {
        return Str::upper(Str::limit(pathinfo($this->name, PATHINFO_EXTENSION), 10, '')) ?: 'Fichier';
    }

    public function content(bool $download)
    {
        $disk = Storage::disk('local');
        abort_unless($disk->exists($this->path), 404);

        return $disk->response($this->path, $this->name, [
            'Content-Type' => $this->mime_type ?? 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ], ! $download && $this->canPreview() ? 'inline' : 'attachment');
    }
}
