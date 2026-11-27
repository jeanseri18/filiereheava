<?php

namespace App\Policies;

use App\Models\ShareGroup;
use App\Models\User;

class ShareGroupPolicy
{
    public function view(User $user, ShareGroup $group): bool
    {
        return in_array($user->role, ['admin', 'pca', 'vise', 'directeurexecutif'], true)
            || ShareGroup::query()->whereKey($group->id)->includesUser($user)->exists();
    }

    public function update(User $user, ShareGroup $group): bool
    {
        return $user->role === 'admin' || (int) $group->id_user === (int) $user->id;
    }
}
