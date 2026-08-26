<?php

namespace App\Http\Controllers\Worker;

use App\Enums\ExecutionStatus;
use App\Enums\JobStatus;
use App\Http\Controllers\Controller;
use App\Models\Execution;
use App\Models\WorkJob;
use Illuminate\Http\Request;

class WorkerController extends Controller
{
    public function claim(Request $request)
    {
        $job = WorkJob::query()
            ->where('status', JobStatus::QUEUED)
            ->orderByRaw("CASE priority WHEN 'URGENT' THEN 1 WHEN 'HIGH' THEN 2 WHEN 'NORMAL' THEN 3 ELSE 4 END")
            ->first();

        if (! $job) {
            return response()->json(['job' => null]);
        }

        $job->forceFill(['status' => JobStatus::DISPATCHING])->save();

        return $job;
    }

    public function heartbeat(Execution $execution)
    {
        $execution->forceFill(['heartbeat_at' => now(), 'status' => ExecutionStatus::RUNNING])->save();

        return ['ok' => true];
    }

    public function complete(Execution $execution, Request $request)
    {
        $execution->forceFill([
            'status' => ExecutionStatus::SUCCESS,
            'output' => $request->input('output'),
            'stdout' => $request->input('stdout'),
            'finished_at' => now(),
        ])->save();

        $execution->job->forceFill(['status' => JobStatus::SUCCESS, 'result' => $request->input('output'), 'finished_at' => now()])->save();

        return $execution;
    }

    public function fail(Execution $execution, Request $request)
    {
        $execution->forceFill([
            'status' => ExecutionStatus::FAILED,
            'error_code' => $request->input('error_code', 'UNKNOWN'),
            'error_message' => $request->input('error_message'),
            'finished_at' => now(),
        ])->save();

        $execution->job->forceFill(['status' => JobStatus::FAILED, 'failure_class' => $request->input('error_code'), 'finished_at' => now()])->save();

        return $execution;
    }
}
