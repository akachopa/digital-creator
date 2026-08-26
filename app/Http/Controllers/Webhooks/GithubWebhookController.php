<?php

namespace App\Http\Controllers\Webhooks;

use App\Http\Controllers\Controller;
use App\Jobs\GitHub\ProcessGithubWebhook;
use App\Services\GitHub\GitHubService;
use Illuminate\Http\Request;

class GithubWebhookController extends Controller
{
    public function __invoke(Request $request, GitHubService $github)
    {
        $secret = config('ai.github.webhook_secret');
        if ($secret) {
            $sig = $request->header('X-Hub-Signature-256');
            $expected = 'sha256='.hash_hmac('sha256', $request->getContent(), $secret);
            abort_unless(is_string($sig) && hash_equals($expected, $sig), 401);
        }

        $event = $github->ingestWebhook(
            $request->header('X-GitHub-Event', 'unknown'),
            $request->all(),
            $request->headers->all(),
        );

        ProcessGithubWebhook::dispatch($event->id)->onQueue('default');

        return response()->json(['ok' => true, 'id' => $event->id]);
    }
}
