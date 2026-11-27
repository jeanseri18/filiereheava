<?php
// app/Models/Document.php

namespace App\Models;

use App\Models\Concerns\HasDocumentLabels;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Document extends Model
{
    use HasFactory;
    use HasDocumentLabels;

    public const STATUS_AVAILABLE = 'validé';

    public const STATUS_ARCHIVED = 'archivé';

    protected $attributes = ['status' => self::STATUS_AVAILABLE];

    protected $fillable = [
        'nom', 'file_url', 'id_creator', 'type_doc', 'type_share', 'status',
        'label_year_id', 'label_type_id', 'label_project_id', 'label_service_id', 'label_sector_id',
    ];

    public function files(): HasMany
    {
        return $this->hasMany(DocumentFile::class)->orderBy('id');
    }

    public function isArchived(): bool
    {
        return $this->status === self::STATUS_ARCHIVED;
    }

    public function attachmentCount(): int
    {
        $count = $this->files_count ?? ($this->relationLoaded('files') ? $this->files->count() : $this->files()->count());

        return (int) $count + (int) filled($this->file_url);
    }

    public function scopeSharedWith(Builder $query, User $user): Builder
    {
        return $query->whereHas('shares', function (Builder $query) use ($user) {
            $query->where('id_user', $user->id)
                ->orWhereHas('group', function (Builder $query) use ($user) {
                    $query->where('id_user', $user->id)
                        ->orWhereHas('members', fn (Builder $query) => $query->whereKey($user->id));
                });
        });
    }

    // Relation avec l'utilisateur (créateur du document)
    public function creator()
    {
        return $this->belongsTo(User::class, 'id_creator');
    }
    public function sharedUsers()
    {
        return $this->belongsToMany(User::class, 'shares', 'id_document', 'id_user');
    }

    public function shares()
    {
        return $this->hasMany(Share::class, 'id_document');
    }
    public function sharedGroups()
    {
        return $this->belongsToMany(ShareGroup::class, 'shares', 'id_document', 'id_group');
    }
}
