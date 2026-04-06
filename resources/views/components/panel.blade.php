@php
    $fw = $ui['framework'] ?? 'bootstrap';
    $inc = $ui['include_assets'] ?? true;
@endphp

@if($inc && $fw === 'bootstrap')
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
@elseif($inc && $fw === 'tailwind')
    <script src="https://cdn.tailwindcss.com"></script>
@endif

<div
    class="scheduler-report-panel {{ $fw === 'tailwind' ? 'text-gray-900' : '' }}"
    style="--sr-theme: {{ $ui['theme_color'] ?? '#0d6efd' }}; --sr-surface: {{ $ui['surface_color'] ?? '#f8f9fa' }}; --sr-radius: {{ $ui['card_radius'] ?? '0.5rem' }}"
>
    @if($fw === 'bootstrap')
        <div class="card shadow-sm" style="border-radius: var(--sr-radius)">
            <div class="card-header d-flex justify-content-between align-items-center bg-white">
                <span class="fw-semibold">{{ $title }}</span>
                <a href="{{ route('scheduler-report.index') }}" class="small" style="color: var(--sr-theme)">Full report</a>
            </div>
            <div class="card-body p-0">
                @include('scheduler-report::partials.task-table', ['tasks' => $tasks, 'ui' => $ui])
            </div>
        </div>
    @else
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm" style="border-radius: var(--sr-radius)">
            <div class="flex items-center justify-between border-b border-gray-100 px-4 py-3">
                <span class="font-semibold">{{ $title }}</span>
                <a href="{{ route('scheduler-report.index') }}" class="text-sm font-medium" style="color: var(--sr-theme)">Full report</a>
            </div>
            <div class="p-0">
                @include('scheduler-report::partials.task-table', ['tasks' => $tasks, 'ui' => $ui])
            </div>
        </div>
    @endif
</div>

@if($inc && $fw === 'bootstrap')
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
@endif
