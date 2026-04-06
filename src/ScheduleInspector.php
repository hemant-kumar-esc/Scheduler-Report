<?php

namespace SchedulerReport\LaravelSchedulerDashboard;

use Illuminate\Support\Facades\Artisan;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskStateStore;

class ScheduleInspector
{
    public function __construct(protected TaskStateStore $store) {}

    /**
     * @return array<int, array<string, mixed>>
     */
    public function rawTasks(): array
    {
        $tz = (string) config('app.timezone');
        Artisan::call('scheduler-report:inspect', ['--timezone' => $tz]);
        $decoded = json_decode(trim(Artisan::output()), true);

        return is_array($decoded) ? $decoded : [];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function tasksWithTracker(): array
    {
        $tasks = $this->rawTasks();

        foreach ($tasks as $task) {
            $this->store->hydrateFromTaskRow($task);
        }

        return $this->store->decorateTasks($tasks);
    }

    /**
     * @return array<string, mixed>|null
     */
    public function findTask(string $id): ?array
    {
        foreach ($this->rawTasks() as $task) {
            if (($task['id'] ?? null) === $id) {
                return $task;
            }
        }

        return null;
    }
}
