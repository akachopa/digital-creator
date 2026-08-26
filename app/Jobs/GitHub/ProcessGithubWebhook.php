<?php

namespace App\Jobs\GitHub;

use App\Models\WebhookEvent;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessGithubWebhook implements ShouldQueue
{
    use Queueable;

    public function __construct(public string $eventId) {}

    public function handle(): void
    {
        $event = WebhookEvent::query()->find($this->eventId);
        if (! $event || $event->status === 'PROCESSED') {
            return;
        }

        $event->forceFill(['status' => 'PROCESSED', 'processed_at' => now()])->save();
    }
}
