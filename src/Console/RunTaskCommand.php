<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Console;

use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Schedule;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskIdentity;

class RunTaskCommand extends Command
{
    protected $signature = 'scheduler-report:run-task {task_id : The SHA-256 ID of the task to run}';

    protected $description = 'Run a specific scheduled task by its dashboard ID';

    public function handle(Schedule $schedule): int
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

            $this->info('Running: '.($event->command ?? $event->getSummaryForDisplay()));

            $event->run(app());

            $exitCode = (int) ($event->exitCode ?? 0);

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
