<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;

class RoleSeeder extends Seeder
{
    /**
     * Roles mirror the existing `role` and `permissionrh` columns on users
     * so Filament navigation/authorization can use Spatie Permission without
     * changing how the legacy controllers read those columns.
     */
    public function run(): void
    {
        $roles = [
            'vise', 'directeurexecutif', 'pca', 'secretariat', 'admin', 'user', 'manager', 'stagiaire',
            'rh', 'demandeur', 'valideur', 'superieur',
        ];

        foreach ($roles as $role) {
            Role::findOrCreate($role, 'web');
        }

        User::query()->each(function (User $user) {
            $toSync = array_filter([$user->role, $user->permissionrh]);
            if ($toSync !== []) {
                $user->syncRoles($toSync);
            }
        });
    }
}
