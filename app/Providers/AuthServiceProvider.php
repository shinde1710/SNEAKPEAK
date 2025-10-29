<?php

namespace App\Providers;

use Illuminate\Foundation\Support\Providers\AuthServiceProvider as ServiceProvider;
use Illuminate\Support\Facades\Gate;

class AuthServiceProvider extends ServiceProvider
{
    /**
     * The model to policy mappings for the application.
     *
     * @var array<class-string, class-string>
     */
    protected $policies = [
        'App\Models\Product' => 'App\Policies\ProductPolicy',
        'App\Models\Order' => 'App\Policies\OrderPolicy',
        'App\Models\User' => 'App\Policies\UserPolicy',
    ];

    /**
     * Register any authentication / authorization services.
     */
    public function boot(): void
    {
        $this->registerPolicies();

        // Define admin gate
        Gate::define('admin-access', function ($user) {
            return $user->isAdmin();
        });

        // Define role-based gates
        Gate::define('manage-products', function ($user) {
            return in_array($user->role, ['super_admin', 'catalogue_manager']);
        });

        Gate::define('manage-orders', function ($user) {
            return in_array($user->role, ['super_admin', 'ops']);
        });

        Gate::define('view-analytics', function ($user) {
            return in_array($user->role, ['super_admin', 'analyst']);
        });
    }
}
