<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Support;

use Illuminate\Contracts\Cache\Repository as CacheRepository;
use Illuminate\Support\Facades\Cache;
use Throwable;

class TaskStateStore
{
    public function __construct(
        protected string $prefix,
        protected ?string $storeName,
        protected int $ttlSeconds
    ) {}

    protected function cache(): CacheRepository
    {
        return $this->storeName
            ? Cache::store($this->storeName)
            : Cache::store();
    }

    public function key(string $taskId, string $suffix): string
    {
        return $this->prefix.':'.$taskId.':'.$suffix;
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function putTaskMeta(string $taskId, array $data): void
    {
        try {
            $this->cache()->put(
                $this->key($taskId, 'meta'),
                $data,
                $this->ttlSeconds
            );
        } catch (Throwable) {
        }
    }

    /**
     * @return array<string, mixed>|null
     */
    public function getTaskMeta(string $taskId): ?array
    {
        try {
            return $this->cache()->get($this->key($taskId, 'meta'));
        } catch (Throwable) {
            return null;
        }
    }

    public function markStarting(string $taskId): void
    {
        $meta = $this->getTaskMeta($taskId) ?? [];
        $meta['started_at'] = microtime(true);
        $meta['status'] = 'running';
        $this->putTaskMeta($taskId, $meta);
    }

    public function markFinished(string $taskId, float $runtimeSeconds, bool $failed = false, ?string $error = null): void
    {
        $meta = $this->getTaskMeta($taskId) ?? [];
        unset($meta['started_at']);
        $meta['last_run_at'] = now()->toIso8601String();
        $meta['last_duration_ms'] = (int) round($runtimeSeconds * 1000);
        $meta['status'] = $failed ? 'failed' : 'ok';
        $meta['last_error'] = $error;
        $this->putTaskMeta($taskId, $meta);
    }

    /**
     * @param  array<int, array<string, mixed>>  $tasks
     * @return array<int, array<string, mixed>>
     */
    public function decorateTasks(array $tasks): array
    {
        foreach ($tasks as $i => $task) {
            $id = $task['id'] ?? null;
            if (! is_string($id)) {
                continue;
            }

            $meta = $this->getTaskMeta($id) ?? [];

            $runningSince = null;
            if (isset($meta['started_at']) && is_float($meta['started_at'])) {
                $runningSince = $meta['started_at'];
            }

            $tasks[$i]['tracker'] = [
                'last_run_at' => $meta['last_run_at'] ?? null,
                'last_duration_ms' => $meta['last_duration_ms'] ?? null,
                'last_status' => $meta['status'] ?? null,
                'last_error' => $meta['last_error'] ?? null,
                'running_since' => $runningSince,
            ];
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

        $existing = $this->getTaskMeta($id);
        if ($existing !== null) {
            return;
        }

        $this->putTaskMeta($id, [
            'label' => $task['command'] ?? '',
        ]);
    }
}
