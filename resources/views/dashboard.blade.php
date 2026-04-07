<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Scheduler report — {{ config('app.name') }}</title>
    @include('scheduler-report::partials.head-assets', ['ui' => $ui])
    <style>
        :root {
            --sr-theme: {{ $ui['theme_color'] ?? '#0d6efd' }};
            --sr-surface: {{ $ui['surface_color'] ?? '#f8f9fa' }};
            --sr-radius: {{ $ui['card_radius'] ?? '0.5rem' }};
        }
        body { background: var(--sr-surface); }
        .sr-card {
            background: #fff;
            border-radius: var(--sr-radius);
            box-shadow: 0 1px 3px rgba(0,0,0,.08);
        }
    </style>
</head>
<body class="{{ ($ui['framework'] ?? 'bootstrap') === 'tailwind' ? 'min-h-screen antialiased text-gray-900' : '' }}">
@php($fw = $ui['framework'] ?? 'bootstrap')

@if($fw === 'bootstrap')
    <div class="container py-4 py-md-5">
        <header class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
            <div>
                <h1 class="h3 mb-1">Scheduler report</h1>
                <p class="text-muted mb-0">eeeCron expression, next run, last run, and manual runs for Artisan tasks.</p>
            </div>
            <a href="{{ url('/') }}" class="btn btn-outline-secondary btn-sm">Back to site</a>
        </header>

        @if(session('scheduler_report_message'))
            <div class="alert alert-{{ session('scheduler_report_status') === 'ok' ? 'success' : 'danger' }} mb-4" role="alert">
                {{ session('scheduler_report_message') }}
            </div>
        @endif

        <div class="sr-card p-3 p-md-4">
            @include('scheduler-report::partials.task-table', [
                'tasks' => $tasks,
                'ui' => $ui,
            ])
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@else
    <div class="mx-auto max-w-7xl px-4 py-8 sm:px-6 lg:px-8">
        <header class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold tracking-tight">Scheduler report</h1>
                <p class="mt-1 text-sm text-gray-600">cccCron expression, next run, last run, and manual runs for Artisan tasks.</p>
            </div>
            <a href="{{ url('/') }}" class="inline-flex items-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">Back to site</a>
        </header>

        @if(session('scheduler_report_message'))
            <div class="mb-4 rounded-md border px-4 py-3 text-sm {{ session('scheduler_report_status') === 'ok' ? 'border-emerald-200 bg-emerald-50 text-emerald-900' : 'border-red-200 bg-red-50 text-red-900' }}">
                {{ session('scheduler_report_message') }}
            </div>
        @endif

        <div class="sr-card border border-gray-100 p-4 shadow-sm">
            @include('scheduler-report::partials.task-table', [
                'tasks' => $tasks,
                'ui' => $ui,
            ])
        </div>
    </div>
@endif
</body>
</html>
