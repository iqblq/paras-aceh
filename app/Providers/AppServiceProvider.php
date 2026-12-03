<?php

namespace App\Providers;

use App\Auth\NipUsernameUserProvider;
use App\Services\MenuService;
use App\Models\User;
use App\Policies\UserPolicy;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Blade;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    protected $policies = [
        User::class => UserPolicy::class,
    ];

    public function register(): void
    {
        $this->app->singleton(MenuService::class);
    }

    public function boot(): void
    {
        // Custom auth provider
        Auth::provider('nip_username', function ($app, array $config) {
            return new NipUsernameUserProvider($app['hash'], $config['model']);
        });

        // Gates
        Gate::define('superadmin',  fn (User $u) => $u->isSuperadmin());
        Gate::define('admin-kanwil', fn (User $u) => $u->isAdminKanwil());
        Gate::define('admin-kppn',  fn (User $u) => $u->isAdminKppn());
        Gate::define('any-admin',   fn (User $u) => $u->isAdmin());

        // Blade directives: @superadmin ... @endsuperadmin, dst.
        Blade::if('superadmin',  fn () => auth()->check() && auth()->user()->isSuperadmin());
        Blade::if('adminkanwil', fn () => auth()->check() && auth()->user()->isAdminKanwil());
        Blade::if('adminkppn',   fn () => auth()->check() && auth()->user()->isAdminKppn());
        Blade::if('anyadmin',    fn () => auth()->check() && auth()->user()->isAdmin());
        Blade::if('sekretaris',  fn () => auth()->check() && auth()->user()->isSekretaris());

        // Register policies
        Gate::policy(User::class, UserPolicy::class);
    }
}
