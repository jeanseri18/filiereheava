<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TestAccountsSeeder extends Seeder
{
    /**
     * One account per `role` value so every access level can be tested
     * in the application.
     * `permissionrh` is varied too so all four values are covered at least once.
     */
    public function run(): void
    {
        $service = Service::firstOrCreate(['id' => 1], ['nom' => 'Direction Générale']);

        $accounts = [
            ['role' => 'admin', 'permissionrh' => 'rh', 'nom' => 'Compte Admin', 'is_validator' => true],
            ['role' => 'manager', 'permissionrh' => 'valideur', 'nom' => 'Compte Manager', 'is_validator' => true],
            ['role' => 'directeurexecutif', 'permissionrh' => 'valideur', 'nom' => 'Compte Directeur Exécutif', 'is_validator' => true],
            ['role' => 'pca', 'permissionrh' => 'superieur', 'nom' => 'Compte PCA', 'is_validator' => true],
            ['role' => 'vise', 'permissionrh' => 'superieur', 'nom' => 'Compte Viseur', 'is_validator' => false],
            ['role' => 'secretariat', 'permissionrh' => 'demandeur', 'nom' => 'Compte Secrétariat', 'is_validator' => false],
            ['role' => 'user', 'permissionrh' => 'demandeur', 'nom' => 'Compte Utilisateur', 'is_validator' => false],
            ['role' => 'stagiaire', 'permissionrh' => 'demandeur', 'nom' => 'Compte Stagiaire', 'is_validator' => false],
        ];

        foreach ($accounts as $account) {
            User::firstOrCreate(
                ['email' => $account['role'].'@test.local'],
                [
                    'nom' => $account['nom'],
                    'password' => Hash::make('password123'),
                    'role' => $account['role'],
                    'permissionrh' => $account['permissionrh'],
                    'id_service' => $service->id,
                    'is_validator' => $account['is_validator'],
                    'status' => 'actif',
                ]
            );
        }
    }
}
