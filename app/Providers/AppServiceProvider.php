<?php

namespace App\Providers;

use App\Models\User;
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
        Paginator::useBootstrapFive();

        // Phân quyền
        Gate::define('admin', fn (User $user) => $user->isAdmin());               // quản lý toàn hệ thống
        Gate::define('manage-library', fn (User $user) => $user->isStaff());      // admin + thủ thư
        Gate::define('reader', fn (User $user) => $user->isReader());             // độc giả
    }
}
