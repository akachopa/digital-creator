<?php

use App\Http\Controllers\Api\InternalApiController;
use App\Http\Controllers\HealthController;
use App\Http\Controllers\Webhooks\GithubWebhookController;
use App\Http\Controllers\Worker\WorkerController;
use App\Http\Middleware\AuthenticateWorker;
use App\Livewire\Activity\Index as ActivityIndex;
use App\Livewire\Approvals\Index as ApprovalsIndex;
use App\Livewire\Approvals\Show as ApprovalShow;
use App\Livewire\Artifacts\Show as ArtifactShow;
use App\Livewire\Auth\Login;
use App\Livewire\Dashboard;
use App\Livewire\Incidents\Index as IncidentsIndex;
use App\Livewire\Incidents\Show as IncidentShow;
use App\Livewire\Jobs\Index as JobsIndex;
use App\Livewire\Jobs\Show as JobShow;
use App\Livewire\Metrics\Index as MetricsIndex;
use App\Livewire\Objectives\Create as ObjectiveCreate;
use App\Livewire\Objectives\Index as ObjectivesIndex;
use App\Livewire\Objectives\Show as ObjectiveShow;
use App\Livewire\Projects\Index as ProjectsIndex;
use App\Livewire\Projects\Show as ProjectShow;
use App\Livewire\Resources\Index as ResourcesIndex;
use App\Livewire\Resources\Show as ResourceShow;
use App\Livewire\Settings\Index as SettingsIndex;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/health', HealthController::class);
Route::post('/webhooks/github', GithubWebhookController::class);

Route::middleware(['throttle:60,1', AuthenticateWorker::class])
    ->prefix('worker')
    ->group(function () {
        Route::post('/jobs/claim', [WorkerController::class, 'claim']);
        Route::post('/executions/{execution}/heartbeat', [WorkerController::class, 'heartbeat']);
        Route::post('/executions/{execution}/complete', [WorkerController::class, 'complete']);
        Route::post('/executions/{execution}/fail', [WorkerController::class, 'fail']);
    });

Route::middleware('guest')->group(function () {
    Route::get('/login', Login::class)->name('login');
});

Route::post('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();

    return redirect()->route('login');
})->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/', Dashboard::class)->name('dashboard');
    Route::get('/objectives', ObjectivesIndex::class)->name('objectives.index');
    Route::get('/objectives/create', ObjectiveCreate::class)->name('objectives.create');
    Route::get('/objectives/{objective}', ObjectiveShow::class)->name('objectives.show');
    Route::get('/projects', ProjectsIndex::class)->name('projects.index');
    Route::get('/projects/{project}', ProjectShow::class)->name('projects.show');
    Route::get('/jobs', JobsIndex::class)->name('jobs.index');
    Route::get('/jobs/{job}', JobShow::class)->name('jobs.show');
    Route::get('/approvals', ApprovalsIndex::class)->name('approvals.index');
    Route::get('/approvals/{approval}', ApprovalShow::class)->name('approvals.show');
    Route::get('/resources', ResourcesIndex::class)->name('resources.index');
    Route::get('/resources/{resource}', ResourceShow::class)->name('resources.show');
    Route::get('/incidents', IncidentsIndex::class)->name('incidents.index');
    Route::get('/incidents/{incident}', IncidentShow::class)->name('incidents.show');
    Route::get('/activity', ActivityIndex::class)->name('activity.index');
    Route::get('/metrics', MetricsIndex::class)->name('metrics.index');
    Route::get('/settings/{section?}', SettingsIndex::class)->name('settings.index');
    Route::get('/artifacts/{artifact}', ArtifactShow::class)->name('artifacts.show');
});

Route::middleware(['auth', 'throttle:60,1'])->prefix('api/internal/v1')->group(function () {
    Route::get('/objectives', [InternalApiController::class, 'objectives']);
    Route::post('/objectives', [InternalApiController::class, 'storeObjective']);
    Route::get('/objectives/{objective}', [InternalApiController::class, 'showObjective']);
    Route::post('/objectives/{objective}/start', [InternalApiController::class, 'start']);
    Route::post('/objectives/{objective}/cancel', [InternalApiController::class, 'cancel']);
    Route::get('/jobs', [InternalApiController::class, 'jobs']);
    Route::get('/jobs/{job}', [InternalApiController::class, 'showJob']);
    Route::post('/jobs/{job}/retry', [InternalApiController::class, 'retry']);
    Route::post('/jobs/{job}/cancel', [InternalApiController::class, 'cancelJob']);
    Route::get('/resources', [InternalApiController::class, 'resources']);
    Route::post('/resources/{resource}/health', [InternalApiController::class, 'health']);
    Route::get('/approvals', [InternalApiController::class, 'approvals']);
    Route::post('/approvals/{approval}/approve', [InternalApiController::class, 'approve']);
    Route::post('/approvals/{approval}/reject', [InternalApiController::class, 'reject']);
    Route::get('/projects/{project}/activity', [InternalApiController::class, 'activity']);
});
