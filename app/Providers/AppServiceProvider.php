<?php

namespace App\Providers;

use App\Contracts\DeploymentProviderInterface;
use App\Contracts\RepositoryProviderInterface;
use App\Models\AiResource;
use App\Models\User;
use App\Models\WorkJob;
use App\Services\Deployment\DeploymentService;
use App\Services\GitHub\GitHubService;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->app->singleton(RepositoryProviderInterface::class, GitHubService::class);
        $this->app->singleton(DeploymentProviderInterface::class, DeploymentService::class);
    }

    public function boot(): void
    {
        Route::bind('job', fn (string $value) => WorkJob::query()->findOrFail($value));
        Route::bind('resource', fn (string $value) => AiResource::query()->findOrFail($value));

        Gate::define('viewHorizon', function (?User $user) {
            return $user?->isAdmin() ?? false;
        });

        Gate::define('operate', fn (User $user) => $user->canOperate());
        Gate::define('admin', fn (User $user) => $user->isAdmin());
        Gate::define('approve', fn (User $user) => $user->isAdmin());
    }
}
