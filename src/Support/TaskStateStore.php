<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Support;

use SchedulerReport\LaravelSchedulerDashboard\Models\TaskRun;
use Throwable;

class TaskStateStore
{
    public function markStarting(string $taskId, ?string $command = null): void
    {
        try {
            TaskRun::updateOrCreate(
                ['task_id' => $taskId],
                [
                    'command' => $command,
                    'started_at' => microtime(true),
                    'status' => 'running',
                ]
            );
        } catch (Throwable) {
        }
    }

    public function markFinished(string $taskId, float $runtimeSeconds, bool $failed = false, ?string $error = null): void
    {
        try {
            TaskRun::updateOrCreate(
                ['task_id' => $taskId],
                [
                    'started_at' => null,
                    'last_run_at' => now(),
                    'last_duration_ms' => (int) round($runtimeSeconds * 1000),
                    'status' => $failed ? 'failed' : 'ok',
                    'last_error' => $error,
                ]
            );
        } catch (Throwable) {
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     * @return array<int, array<string, mixed>>
     */
    public function decorateTasks(array $tasks): array
    {
        $ids = array_filter(array_column($tasks, 'id'), 'is_string');

        if ($ids === []) {
            return $this->withEmptyTracker($tasks);
        }

        try {
            $rows = TaskRun::whereIn('task_id', $ids)
                ->get()
                ->keyBy('task_id');
        } catch (Throwable) {
            return $this->withEmptyTracker($tasks);
        }

        foreach ($tasks as $i => $task) {
            $id = $task['id'] ?? null;
            $row = is_string($id) ? ($rows[$id] ?? null) : null;

            if ($row) {
                $runningSince = $row->started_at;

                $tasks[$i]['tracker'] = [
                    'last_run_at' => $row->last_run_at?->toIso8601String(),
                    'last_duration_ms' => $row->last_duration_ms,
                    'last_status' => $row->status,
                    'last_error' => $row->last_error,
                    'running_since' => is_numeric($runningSince) ? (float) $runningSince : null,
                ];
            } else {
                $tasks[$i]['tracker'] = [
                    'last_run_at' => null,
                    'last_duration_ms' => null,
                    'last_status' => null,
                    'last_error' => null,
                    'running_since' => null,
                ];
            }
        }

        return $tasks;
    }

    /**
     * @param  array<string, mixed>  $task
     */
    public function hydrateFromTaskRow(array $task): void
    {
        $id = $task['id'] ?? null;
        if (! is_string($id)) {
            return;
        }

        try {
            TaskRun::firstOrCreate(
                ['task_id' => $id],
                ['command' => $task['command'] ?? '']
            );
        } catch (Throwable) {
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     * @return array<int, array<string, mixed>>
     */
    protected function withEmptyTracker(array $tasks): array
    {
        foreach ($tasks as $i => $task) {
            $tasks[$i]['tracker'] = [
                'last_run_at' => null,
                'last_duration_ms' => null,
                'last_status' => null,
                'last_error' => null,
                'running_since' => null,
            ];
        }

        return $tasks;
    }
}
