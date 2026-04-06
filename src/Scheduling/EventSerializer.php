<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Scheduling;

use Cron\CronExpression;
use DateTimeZone;
use Illuminate\Console\Scheduling\CallbackEvent;
use Illuminate\Console\Scheduling\Event;
use Illuminate\Support\Carbon;
use ReflectionClass;
use ReflectionFunction;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskIdentity;

class EventSerializer
{
    /**
     * @return array<int, array<string, mixed>>
     */
    public static function serializeCollection(iterable $events, DateTimeZone $displayTimezone): array
    {
        $rows = [];

        foreach ($events as $event) {
            if (! $event instanceof Event) {
                continue;
            }

            foreach (self::rowsForEvent($event, $displayTimezone) as $row) {
                $rows[] = $row;
            }
        }

        return $rows;
    }

    /**
     * @return list<array<string, mixed>>
     */
    protected static function rowsForEvent(Event $event, DateTimeZone $displayTimezone): array
    {
        $command = $event->command ?? '';
        $description = $event->description ?? '';
        $summaryCommand = $command;

        if ($event instanceof CallbackEvent) {
            $summaryCommand = $event->getSummaryForDisplay();

            if (in_array($summaryCommand, ['Closure', 'Callback'], true)) {
                $summaryCommand = 'Closure at: '.self::closureLocation($event);
            }
        } elseif (method_exists($event, 'normalizeCommand')) {
            $summaryCommand = $event->normalizeCommand($command);
        }

        $expression = $event->expression;
        $next = self::nextDueDate($event, $expression, $displayTimezone);
        $runnable = self::isArtisanRunnable($event);
        $artisanInvocation = $runnable ? self::extractArtisanInvocation($event) : null;

        $row = [
            'id' => TaskIdentity::fromEvent($event),
            'expression' => $expression,
            'command' => $summaryCommand,
            'description' => $description ?: null,
            'next_due_date' => $next->format('Y-m-d H:i:s P'),
            'next_due_human' => $next->diffForHumans(),
            'timezone' => $displayTimezone->getName(),
            'has_mutex' => $event->mutex->exists($event),
            'repeat_seconds' => $event->isRepeatable() ? $event->repeatSeconds : null,
            'environments' => $event->environments,
            'runnable' => $runnable,
            'artisan_invocation' => $artisanInvocation,
            'event_timezone' => $event->timezone ?? config('app.timezone'),
        ];

        return [$row];
    }

    protected static function nextDueDate(Event $event, string $expression, DateTimeZone $displayTimezone): Carbon
    {
        $eventTz = $event->timezone ?? config('app.timezone');

        $nextDueDate = Carbon::instance(
            (new CronExpression($expression))
                ->getNextRunDate(Carbon::now()->setTimezone($eventTz))
                ->setTimezone($displayTimezone)
        );

        if (! $event->isRepeatable()) {
            return $nextDueDate;
        }

        $previousDueDate = Carbon::instance(
            (new CronExpression($expression))
                ->getPreviousRunDate(Carbon::now()->setTimezone($eventTz), allowCurrentDate: true)
                ->setTimezone($displayTimezone)
        );

        $now = Carbon::now()->setTimezone($eventTz);

        if (! $now->copy()->startOfMinute()->eq($previousDueDate)) {
            return $nextDueDate;
        }

        return $now
            ->endOfSecond()
            ->ceilSeconds($event->repeatSeconds);
    }

    protected static function isArtisanRunnable(Event $event): bool
    {
        if ($event instanceof CallbackEvent) {
            return false;
        }

        $command = trim((string) ($event->command ?? ''));

        return $command !== '' && str_contains(strtolower($command), 'artisan');
    }

    protected static function extractArtisanInvocation(Event $event): ?string
    {
        $raw = trim((string) ($event->command ?? ''));

        if ($raw === '') {
            return null;
        }

        if (method_exists($event, 'normalizeCommand')) {
            $raw = $event->normalizeCommand($raw);
        }

        if (preg_match('/artisan\s+(.+)/i', $raw, $m)) {
            return trim($m[1], " \t\n\r\0\x0B\"'");
        }

        return null;
    }

    protected static function closureLocation(CallbackEvent $event): string
    {
        $callback = (new ReflectionClass($event))->getProperty('callback')->getValue($event);

        if ($callback instanceof \Closure) {
            $function = new ReflectionFunction($callback);

            $file = $function->getFileName() ?: '';
            $file = str_replace(base_path().DIRECTORY_SEPARATOR, '', $file);

            return sprintf('%s:%s', $file, $function->getStartLine());
        }

        if (is_string($callback)) {
            return $callback;
        }

        if (is_array($callback)) {
            $className = is_string($callback[0]) ? $callback[0] : $callback[0]::class;

            return sprintf('%s::%s', $className, $callback[1]);
        }

        return sprintf('%s::__invoke', $callback::class);
    }
}
