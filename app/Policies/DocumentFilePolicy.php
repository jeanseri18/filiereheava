<?php

namespace App\Policies;

use App\Models\DocumentFile;
use App\Models\User;

class DocumentFilePolicy
{
    public function view(User $user, DocumentFile $file): bool
    {
        if ($file->document_id !== null) {
            return $user->can('view', $file->document);
        }

        return $this->update($user, $file) || DocumentFile::query()->whereKey($file->id)->accessibleIndependently($user)->exists();
    }

    public function update(User $user, DocumentFile $file): bool
    {
        if ($file->document_id !== null) {
            return $user->can('update', $file->document);
        }

        return $user->role === 'admin' || (int) $file->id_creator === (int) $user->id;
    }

    public function delete(User $user): bool
    {
        return $user->role === 'admin';
    }
}
