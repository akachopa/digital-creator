<?php

namespace App\Http\Controllers;

use App\Services\Monitoring\MonitoringService;
use Illuminate\Http\JsonResponse;

class HealthController extends Controller
{
    public function __invoke(MonitoringService $monitoring): JsonResponse
    {
        $health = $monitoring->health();
        $code = $health['status'] === 'ok' ? 200 : 503;

        return response()->json($health, $code);
    }
}
