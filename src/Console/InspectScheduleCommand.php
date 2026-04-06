<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Console;

use DateTimeZone;
use Illuminate\Console\Command;
use Illuminate\Console\Scheduling\Schedule;
use SchedulerReport\LaravelSchedulerDashboard\Scheduling\EventSerializer;

class InspectScheduleCommand extends Command
{
    protected $signature = 'scheduler-report:inspect {--timezone= : Display timezone for schedules}';

    protected $description = 'Output scheduled tasks as JSON (used internally by the scheduler dashboard)';

    public function handle(Schedule $schedule): int
    {
        $timezoneName = $this->option('timezone') ?: config('app.timezone');
        $timezone = new DateTimeZone($timezoneName);

        $rows = EventSerializer::serializeCollection($schedule->events(), $timezone);

        $this->output->write(json_encode($rows, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES));

        return self::SUCCESS;
    }
}
