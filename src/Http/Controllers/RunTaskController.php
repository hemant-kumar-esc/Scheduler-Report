<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Facades\Artisan;

class RunTaskController extends Controller
{
    public function __invoke(Request $request)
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
            'task_id' => ['required', 'string', 'regex:/^[a-f0-9]{64}$/'],
        ]);

        $exitCode = Artisan::call('scheduler-report:run-task', [
            'task_id' => $validated['task_id'],
        ]);

        $output = trim(Artisan::output());

        if ($output === '') {
            $output = $exitCode === 0
                ? 'Task completed successfully.'
                : 'Task failed with exit code '.$exitCode.'.';
        }

        if ($request->wantsJson()) {
            return response()->json([
                'exit_code' => $exitCode,
                'message' => $output,
            ]);
        }

        return redirect()
            ->route('scheduler-report.index')
            ->with('scheduler_report_status', $exitCode === 0 ? 'ok' : 'error')
            ->with('scheduler_report_message', $output);
    }
}
