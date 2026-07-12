<?php

namespace App\Providers;

use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        // Mendefinisikan aturan Gate bernama 'isAdmin'
        // Gate otomatis mengekstrak data user yang sedang login ke variabel $user
        Gate::define('isAdmin', function (User $user) {
            return $user->role === 'admin';
            // Mengembalikan nilai TRUE jika role-nya admin, FALSE jika bukan.
        });
    }
}
