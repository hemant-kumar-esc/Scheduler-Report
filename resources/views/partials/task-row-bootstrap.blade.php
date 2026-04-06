@php
    $tr = $t['tracker'] ?? [];
    $status = $tr['last_status'] ?? null;
    $runningSince = $tr['running_since'] ?? null;
    $lastAt = ! empty($tr['last_run_at']) ? \Illuminate\Support\Carbon::parse($tr['last_run_at']) : null;
    $durationMs = $tr['last_duration_ms'] ?? null;
    $theme = $ui['theme_color'] ?? '#0d6efd';
@endphp
<tr>
    <td><code class="small">{{ $t['expression'] ?? '' }}</code></td>
    <td>
        <div class="fw-medium">{{ $t['command'] ?? '' }}</div>
        @if(!empty($t['description']))
            <div class="text-muted small">{{ $t['description'] }}</div>
        @endif
        @if(!empty($t['environments']))
            <div class="mt-1"><span class="badge text-bg-secondary">Env: {{ implode(', ', $t['environments']) }}</span></div>
        @endif
    </td>
    <td>
        <div>{{ $t['next_due_human'] ?? '' }}</div>
        <div class="text-muted small">{{ $t['next_due_date'] ?? '' }}</div>
    </td>
    <td>
        @if($lastAt)
            <span title="{{ $lastAt->toIso8601String() }}">{{ $lastAt->diffForHumans() }}</span>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
    <td>
        @if($runningSince)
            <span class="badge text-bg-warning text-dark">Running {{ \Illuminate\Support\Carbon::createFromTimestamp((float) $runningSince)->diffForHumans(null, true) }}</span>
        @elseif($durationMs !== null)
            {{ number_format($durationMs / 1000, 2) }}s
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
    <td>
        @if($runningSince)
            <span class="badge rounded-pill text-bg-warning text-dark">Running</span>
        @elseif($status === 'failed')
            <span class="badge rounded-pill text-bg-danger" title="{{ $tr['last_error'] ?? '' }}">Failed</span>
        @elseif($status === 'ok')
            <span class="badge rounded-pill text-bg-success">OK</span>
        @elseif($t['has_mutex'] ?? false)
            <span class="badge rounded-pill text-bg-secondary">Mutex</span>
        @else
            <span class="text-muted">—</span>
        @endif
    </td>
    <td class="text-end">
        @if(!empty($t['runnable']) && ($can_run_now ?? false))
            <form action="{{ route('scheduler-report.run') }}" method="post" class="d-inline">
                @csrf
                <input type="hidden" name="task_id" value="{{ $t['id'] }}">
                <button type="submit" class="btn btn-sm text-white" style="background: {{ $theme }}; border-color: {{ $theme }};">Run now</button>
            </form>
        @else
            <span class="text-muted small">—</span>
        @endif
    </td>
</tr>
