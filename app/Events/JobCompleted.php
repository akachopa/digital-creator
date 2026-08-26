<?php

namespace App\Events;

use App\Models\WorkJob;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class JobCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(public WorkJob $job) {}
}
