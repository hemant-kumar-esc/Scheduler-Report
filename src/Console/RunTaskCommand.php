<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Console;

use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Schedule;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskIdentity;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskStateStore;
use Throwable;

class RunTaskCommand extends Command
{
    protected $signature = 'scheduler-report:run-task {task_id : The SHA-256 ID of the task to run}';

    protected $description = 'Run a specific scheduled task by its dashboard ID';

    public function handle(Schedule $schedule, TaskStateStore $store): int
    {
        $targetId = $this->argument('task_id');

        foreach ($schedule->events() as $event) {
            if (TaskIdentity::fromEvent($event) !== $targetId) {
                continue;
            }

            if ($event instanceof CallbackEvent) {
                $this->error('Closure/callback tasks cannot be triggered from the dashboard.');

                return self::FAILURE;
            }

            $label = $event->command ?? $event->getSummaryForDisplay();
            $this->info('Running: '.$label);

            $store->markStarting($targetId, TaskIdentity::normalizeCommand($event));

            $start = microtime(true);
            $failed = false;
            $errorMsg = null;

            try {
                $event->run(app());
            } catch (Throwable $e) {
                $failed = true;
                $errorMsg = $e->getMessage();
            }

            $runtime = microtime(true) - $start;
            $exitCode = $failed ? 1 : (int) ($event->exitCode ?? 0);

            if ($exitCode !== 0) {
                $failed = true;
            }

            $store->markFinished($targetId, $runtime, $failed, $errorMsg);

            if ($exitCode === 0) {
                $this->info('Task completed successfully.');
            } else {
                $this->error('Task finished with exit code '.$exitCode.'.');
            }

            return $exitCode;
        }

        $this->error('No scheduled task found with id: '.$targetId);

        return self::FAILURE;
    }
}
