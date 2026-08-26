<?php

namespace Tests\Feature;

use App\Models\Approval;
use App\Models\Artifact;
use App\Models\Incident;
use App\Models\Objective;
use App\Models\Project;
use App\Models\User;
use App\Models\WorkJob;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SmokePagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_primary_pages_render_with_seed_data(): void
    {
        $this->seed();
        $user = User::query()->where('email', 'robbi@aicompany.test')->firstOrFail();

        $objective = Objective::query()->firstOrFail();
        $project = Project::query()->firstOrFail();
        $job = WorkJob::query()->firstOrFail();
        $approval = Approval::query()->firstOrFail();
        $incident = Incident::query()->firstOrFail();
        $artifact = Artifact::query()->firstOrFail();
        $resource = $user->company->resources()->firstOrFail();

        $this->actingAs($user);

        foreach ([
            '/',
            '/objectives',
            '/objectives/create',
            '/objectives/'.$objective->id,
            '/projects',
            '/projects/'.$project->id,
            '/jobs',
            '/jobs/'.$job->id,
            '/approvals',
            '/approvals/'.$approval->id,
            '/resources',
            '/resources/'.$resource->id,
            '/incidents',
            '/incidents/'.$incident->id,
            '/activity',
            '/metrics',
            '/settings',
            '/settings/policies',
            '/artifacts/'.$artifact->id,
        ] as $uri) {
            $this->get($uri)->assertOk();
        }
    }

    public function test_internal_api_lists_objectives(): void
    {
        $this->seed();
        $user = User::query()->where('email', 'robbi@aicompany.test')->firstOrFail();

        $this->actingAs($user)
            ->getJson('/api/internal/v1/objectives')
            ->assertOk()
            ->assertJsonPath('data.0.title', 'Build AI Receipt Extractor MVP');
    }
}
