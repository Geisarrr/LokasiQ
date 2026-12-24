<?php

namespace App\Jobs;

use App\Services\Shared\AutomationSchedulerService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;

class ProcessAreaChoiceDeadlinesJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    /** @var array<int, int> */
    public array $backoff = [10, 60];

    public function handle(AutomationSchedulerService $service): void
    {
        $service->processAreaChoiceRemindersAndDeadlines();
    }
}
