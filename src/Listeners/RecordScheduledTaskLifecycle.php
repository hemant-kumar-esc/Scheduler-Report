<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Listeners;

use Illuminate\Console\Events\ScheduledTaskFailed;
use Illuminate\Console\Events\ScheduledTaskFinished;
use Illuminate\Console\Events\ScheduledTaskStarting;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskIdentity;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskStateStore;

class RecordScheduledTaskLifecycle
{
    public function __construct(protected TaskStateStore $store) {}

    public function handleStarting(ScheduledTaskStarting $event): void
    {
        if (! config('scheduler-report.enabled', true)) {
            return;
        }

        $this->store->markStarting(
            TaskIdentity::fromEvent($event->task),
            TaskIdentity::normalizeCommand($event->task)
        );
    }

    public function handleFinished(ScheduledTaskFinished $event): void
    {
        if (! config('scheduler-report.enabled', true)) {
            return;
        }

        $this->store->markFinished(
            TaskIdentity::fromEvent($event->task),
            $event->runtime,
            false,
            null
        );
    }

    public function handleFailed(ScheduledTaskFailed $event): void
    {
        if (! config('scheduler-report.enabled', true)) {
            return;
        }

        $this->store->markFinished(
            TaskIdentity::fromEvent($event->task),
            0.0,
            true,
            $event->exception->getMessage()
        );
    }
}
