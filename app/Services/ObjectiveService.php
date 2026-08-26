<?php

namespace App\Services;

use App\Enums\ObjectiveStatus;
use App\Models\Objective;
use App\Models\Project;
use App\Models\User;
use App\Services\Audit\AuditService;
use App\Services\Workflow\WorkflowRunner;
use Illuminate\Support\Str;

class ObjectiveService
{
    public function __construct(
        protected WorkflowRunner $runner,
        protected AuditService $audit,
    ) {}

    public function create(User $user, array $data): Objective
    {
        $objective = Objective::query()->create([
            'company_id' => $user->company_id,
            'title' => $data['title'],
            'slug' => Str::slug($data['title']).'-'.Str::lower(Str::random(4)),
            'description' => $data['description'] ?? null,
            'goal' => $data['goal'] ?? null,
            'success_criteria' => $data['success_criteria'] ?? [],
            'constraints' => $data['constraints'] ?? [],
            'priority' => $data['priority'] ?? 'NORMAL',
            'risk_level' => $data['risk_level'] ?? 'MEDIUM',
            'status' => ObjectiveStatus::DRAFT,
            'target_date' => $data['target_date'] ?? null,
            'created_by' => $user->id,
        ]);

        Project::query()->create([
            'company_id' => $user->company_id,
            'objective_id' => $objective->id,
            'name' => $data['project_name'] ?? $objective->title,
            'slug' => Str::slug($data['project_name'] ?? $objective->title).'-'.Str::lower(Str::random(4)),
            'description' => $objective->description,
            'status' => 'PLANNING',
            'stack' => $data['stack'] ?? ['laravel', 'postgresql', 'redis'],
        ]);

        $this->audit->record('objective.created', $objective, after: $objective->toArray(), companyId: $user->company_id);
        $this->audit->activity('Created objective '.$objective->title, [
            'objective_id' => $objective->id,
            'icon' => 'flag',
        ], $user->company_id);

        return $objective->refresh();
    }

    public function start(Objective $objective): Objective
    {
        return $this->runner->start($objective);
    }

    public function cancel(Objective $objective): Objective
    {
        $objective->forceFill(['status' => ObjectiveStatus::CANCELLED])->save();
        $objective->jobs()->whereNotIn('status', ['SUCCESS', 'CANCELLED'])->update(['status' => 'CANCELLED', 'finished_at' => now()]);
        $this->audit->record('objective.cancelled', $objective, companyId: $objective->company_id);

        return $objective;
    }
}
