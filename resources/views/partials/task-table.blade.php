@php
    $fw = $ui['framework'] ?? 'bootstrap';
    $isBs = $fw === 'bootstrap';
    $envs = config('scheduler-report.run_now.allowed_environments');
    $canRunNow = config('scheduler-report.run_now.enabled')
        && ($envs === null || count($envs) === 0 || in_array(app()->environment(), $envs, true));
@endphp

@if($isBs)
    <div class="table-responsive">
        <table class="table table-sm table-striped align-middle mb-0">
            <thead class="table-light">
                <tr>
                    <th scope="col">Schedule</th>
                    <th scope="col">Task</th>
                    <th scope="col">Next run</th>
                    <th scope="col">Last run</th>
                    <th scope="col">Duration</th>
                    <th scope="col">Status</th>
                    <th scope="col" class="text-end">Action</th>
                </tr>
            </thead>
            <tbody>
            @forelse($tasks as $t)
                @include('scheduler-report::partials.task-row-bootstrap', ['t' => $t, 'can_run_now' => $canRunNow])
            @empty
                <tr><td colspan="7" class="text-muted py-4 text-center">No scheduled tasks are defined.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@else
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="min-w-full divide-y divide-gray-200 text-sm">
            <thead class="bg-gray-50 text-left text-xs font-semibold uppercase tracking-wide text-gray-600">
                <tr>
                    <th class="px-3 py-2">Schedule</th>
                    <th class="px-3 py-2">Task</th>
                    <th class="px-3 py-2">Next run</th>
                    <th class="px-3 py-2">Last run</th>
                    <th class="px-3 py-2">Duration</th>
                    <th class="px-3 py-2">Status</th>
                    <th class="px-3 py-2 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100 bg-white">
            @forelse($tasks as $t)
                @include('scheduler-report::partials.task-row-tailwind', ['t' => $t, 'can_run_now' => $canRunNow])
            @empty
                <tr><td class="px-3 py-6 text-center text-gray-500" colspan="7">No scheduled tasks are defined.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
@endif
