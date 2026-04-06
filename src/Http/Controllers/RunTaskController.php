<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use SchedulerReport\LaravelSchedulerDashboard\ScheduleInspector;
use Symfony\Component\Process\Process;

class RunTaskController extends Controller
{
    public function __invoke(Request $request, ScheduleInspector $inspector)
    {
        $config = config('scheduler-report.run_now');

        if (! ($config['enabled'] ?? true)) {
            abort(403, 'Run now is disabled.');
        }

        $envs = $config['allowed_environments'] ?? null;
        if (is_array($envs) && count($envs) > 0 && ! in_array(app()->environment(), $envs, true)) {
            abort(403, 'Run now is not allowed in this environment.');
        }

        $validated = $request->validate([
            'task_id' => ['required', 'string'],
        ]);

        $task = $inspector->findTask($validated['task_id']);

        if ($task === null) {
            abort(404, 'Task not found.');
        }

        if (empty($task['runnable']) || empty($task['artisan_invocation'])) {
            abort(422, 'This task cannot be run from the dashboard.');
        }

        $invocation = trim((string) $task['artisan_invocation']);

        $process = new Process(
            array_merge([PHP_BINARY, base_path('artisan')], $this->tokenizeInvocation($invocation)),
            base_path(),
            null,
            null,
        );

        if (method_exists($process, 'disableTimeout')) {
            $process->disableTimeout();
        }

        $process->run();

        $code = (int) $process->getExitCode();
        $message = trim($process->getOutput()."\n".$process->getErrorOutput());
        if ($message === '') {
            $message = 'Finished with exit code '.$code.'.';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'exit_code' => $code,
                'message' => $message,
            ]);
        }

        return redirect()
            ->route('scheduler-report.index')
            ->with('scheduler_report_status', $code === 0 ? 'ok' : 'error')
            ->with('scheduler_report_message', $message);
    }

    /**
     * @return list<string>
     */
    protected function tokenizeInvocation(string $line): array
    {
        $tokens = [];
        $len = strlen($line);
        $i = 0;

        while ($i < $len) {
            while ($i < $len && ctype_space($line[$i])) {
                $i++;
            }

            if ($i >= $len) {
                break;
            }

            if ($line[$i] === '"') {
                $i++;
                $buf = '';
                while ($i < $len && $line[$i] !== '"') {
                    if ($line[$i] === '\\' && $i + 1 < $len) {
                        $i++;
                    }
                    $buf .= $line[$i];
                    $i++;
                }
                if ($i < $len && $line[$i] === '"') {
                    $i++;
                }
                $tokens[] = $buf;

                continue;
            }

            $start = $i;
            while ($i < $len && ! ctype_space($line[$i])) {
                $i++;
            }

            $tokens[] = substr($line, $start, $i - $start);
        }

        return $tokens;
    }
}
