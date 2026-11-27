<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Service;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        Service::firstOrCreate(['id' => 1], ['nom' => 'Direction Générale']);

        if (app()->environment('local', 'testing')) {
            $this->call([
                UserSeeder::class,
                TestAccountsSeeder::class,
            ]);
        }

        $this->call(RoleSeeder::class);
    }
}
