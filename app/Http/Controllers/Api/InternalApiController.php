<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Models\AiResource;
use App\Models\Approval;
use App\Models\Objective;
use App\Models\WorkJob;
use App\Services\AI\ResourceManager;
use App\Services\ApprovalService;
use App\Services\ObjectiveService;
use App\Services\Workflow\JobDispatcher;
use Illuminate\Http\Request;

class InternalApiController extends Controller
{
    public function objectives(Request $request)
    {
        $company = $request->user()->company_id;

        return Objective::query()->where('company_id', $company)->latest()->paginate(20);
    }

    public function showObjective(Objective $objective)
    {
        $this->authorizeCompany($objective->company_id);

        return $objective->load(['project', 'jobs', 'artifacts']);
    }

    public function storeObjective(Request $request, ObjectiveService $service)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'goal' => ['nullable', 'string'],
            'priority' => ['nullable', 'string'],
            'risk_level' => ['nullable', 'string'],
            'target_date' => ['nullable', 'date'],
            'success_criteria' => ['nullable', 'array'],
        ]);

        return response()->json($service->create($request->user(), $data), 201);
    }

    public function start(Objective $objective, ObjectiveService $service)
    {
        $this->authorizeCompany($objective->company_id);

        return $service->start($objective);
    }

    public function cancel(Objective $objective, ObjectiveService $service)
    {
        $this->authorizeCompany($objective->company_id);

        return $service->cancel($objective);
    }

    public function jobs(Request $request)
    {
        return WorkJob::query()->where('company_id', $request->user()->company_id)->latest()->paginate(30);
    }

    public function showJob(WorkJob $job)
    {
        $this->authorizeCompany($job->company_id);

        return $job->load(['executions', 'artifacts', 'resource', 'dependencies.dependsOn']);
    }

    public function retry(WorkJob $job, JobDispatcher $dispatcher)
    {
        $this->authorizeCompany($job->company_id);
        abort_unless(auth()->user()?->canOperate(), 403);

        return $dispatcher->retry($job);
    }

    public function cancelJob(WorkJob $job, JobDispatcher $dispatcher)
    {
        $this->authorizeCompany($job->company_id);

        return $dispatcher->cancel($job);
    }

    public function resources(Request $request)
    {
        return AiResource::query()->where('company_id', $request->user()->company_id)->get();
    }

    public function health(AiResource $resource, ResourceManager $manager)
    {
        $this->authorizeCompany($resource->company_id);

        return $manager->healthCheck($resource);
    }

    public function approvals(Request $request)
    {
        return Approval::query()->where('company_id', $request->user()->company_id)->latest()->paginate(20);
    }

    public function approve(Approval $approval, ApprovalService $service, Request $request)
    {
        $this->authorizeCompany($approval->company_id);

        return $service->approve($approval, $request->user(), $request->input('reason'));
    }

    public function reject(Approval $approval, ApprovalService $service, Request $request)
    {
        $this->authorizeCompany($approval->company_id);

        return $service->reject($approval, $request->user(), $request->validate(['reason' => 'required|string'])['reason']);
    }

    public function activity(Request $request, string $project)
    {
        return Activity::query()
            ->where('company_id', $request->user()->company_id)
            ->where('project_id', $project)
            ->latest('occurred_at')
            ->limit(100)
            ->get();
    }

    protected function authorizeCompany(?string $companyId): void
    {
        abort_unless($companyId && $companyId === auth()->user()?->company_id, 403);
    }
}
