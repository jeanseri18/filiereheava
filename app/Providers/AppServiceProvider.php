<?php

namespace App\Providers;

use App\Models\User;
use App\Support\InventoryReference;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Paginator::useBootstrap();
        Gate::define('manage-inventory', static fn (User $user): bool => $user->role === 'admin'
            || in_array(InventoryReference::normalize($user->service?->nom), ['SERVICE INFORMATIQUE', 'INFORMATIQUE'], true));

        ini_set('post_max_size', '50M');
        ini_set('upload_max_filesize', '50M');
    }
}
