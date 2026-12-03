<?php

namespace App\Providers;

<<<<<<< HEAD
use Illuminate\Support\ServiceProvider;
use App\Models\User;
use Illuminate\Support\Facades\Gate;


class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
=======
use App\Models\User;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
>>>>>>> 3093e3317533b788af2630b9994cbc352bb04b43
    public function register(): void
    {
        //
    }

<<<<<<< HEAD
    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
         Gate::define('kelola-data', fn (User $user) => $user->hasRole('admin'));
         Gate::define('tambah-data', fn (User $user) => $user->hasRole('admin', 'staff'));
    }
}
=======
    public function boot(): void
    {
        Gate::define('lihat-rekap', fn (User $user) => $user->hasRole('admin'));
    }
}
>>>>>>> 3093e3317533b788af2630b9994cbc352bb04b43
