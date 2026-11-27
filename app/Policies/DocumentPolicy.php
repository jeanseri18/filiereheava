<?php

namespace App\Policies;

use App\Models\Document;
use App\Models\User;

class DocumentPolicy
{
    public function view(User $user, Document $document): bool
    {
        return $document->type_share === 'public'
            || $this->update($user, $document)
            || Document::query()->whereKey($document->id)->sharedWith($user)->exists();
    }

    public function update(User $user, Document $document): bool
    {
        return $user->role === 'admin' || (int) $document->id_creator === (int) $user->id;
    }
}
