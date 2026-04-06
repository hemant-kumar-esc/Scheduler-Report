<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Support;

use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Event;

class TaskIdentity
{
    public static function normalizeCommand(Event $event): string
    {
        $command = $event->command ?? '';

        if ($event instanceof CallbackEvent) {
            $command = $event->getSummaryForDisplay();

            if (in_array($command, ['Closure', 'Callback'], true)) {
                $command = 'closure:'.$event->description;
            }
        }

        $command = method_exists($event, 'normalizeCommand')
            ? $event->normalizeCommand($command)
            : $command;

        return trim($command);
    }

    public static function fromEvent(Event $event): string
    {
        $parts = [
            $event->expression,
            self::normalizeCommand($event),
            (string) ($event->description ?? ''),
            (string) ($event->timezone ?? config('app.timezone')),
        ];

        return hash('sha256', implode('|', $parts));
    }

    /**
     * @param  array{expression?:string,command?:string,description?:string|null,timezone?:string|null}  $row
     */
    public static function fromSerializedRow(array $row): string
    {
        $parts = [
            $row['expression'] ?? '',
            $row['command'] ?? '',
            (string) ($row['description'] ?? ''),
            (string) ($row['timezone'] ?? ''),
        ];

        return hash('sha256', implode('|', $parts));
    }
}
