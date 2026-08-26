<?php

namespace App\Services\Workflow;

use App\Models\Objective;
use App\Models\Workflow;

class WorkflowService
{
    public function defaultWorkflow(): Workflow
    {
        return Workflow::query()->where('code', 'digital_product_factory_v1')->where('status', 'ACTIVE')->firstOrFail();
    }

    public function attachDefault(Objective $objective): Objective
    {
        if (! $objective->workflow_id) {
            $objective->workflow_id = $this->defaultWorkflow()->id;
            $objective->save();
        }

        return $objective->refresh();
    }
}
