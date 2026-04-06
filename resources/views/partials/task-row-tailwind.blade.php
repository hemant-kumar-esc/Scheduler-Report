@php
    $tr = $t['tracker'] ?? [];
    $status = $tr['last_status'] ?? null;
    $runningSince = $tr['running_since'] ?? null;
    $lastAt = ! empty($tr['last_run_at']) ? \Illuminate\Support\Carbon::parse($tr['last_run_at']) : null;
    $durationMs = $tr['last_duration_ms'] ?? null;
@endphp
<tr class="hover:bg-gray-50">
    <td class="px-3 py-2 font-mono text-xs text-gray-800">{{ $t['expression'] ?? '' }}</td>
    <td class="px-3 py-2">
        <div class="font-medium text-gray-900">{{ $t['command'] ?? '' }}</div>
        @if(!empty($t['description']))
            <div class="text-xs text-gray-500">{{ $t['description'] }}</div>
        @endif
        @if(!empty($t['environments']))
            <div class="mt-1"><span class="rounded bg-gray-200 px-2 py-0.5 text-xs text-gray-700">Env: {{ implode(', ', $t['environments']) }}</span></div>
        @endif
    </td>
    <td class="px-3 py-2 text-gray-800">
        <div>{{ $t['next_due_human'] ?? '' }}</div>
        <div class="text-xs text-gray-500">{{ $t['next_due_date'] ?? '' }}</div>
    </td>
    <td class="px-3 py-2 text-gray-800">
        @if($lastAt)
            <span title="{{ $lastAt->toIso8601String() }}">{{ $lastAt->diffForHumans() }}</span>
        @else
            <span class="text-gray-400">—</span>
        @endif
    </td>
    <td class="px-3 py-2 text-gray-800">
        @if($runningSince)
            <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-900">Running {{ \Illuminate\Support\Carbon::createFromTimestamp((float) $runningSince)->diffForHumans(null, true) }}</span>
        @elseif($durationMs !== null)
            {{ number_format($durationMs / 1000, 2) }}s
        @else
            <span class="text-gray-400">—</span>
        @endif
    </td>
    <td class="px-3 py-2">
        @if($runningSince)
            <span class="rounded-full bg-amber-100 px-2 py-1 text-xs font-medium text-amber-900">Running</span>
        @elseif($status === 'failed')
            <span class="rounded-full bg-red-100 px-2 py-1 text-xs font-medium text-red-800" title="{{ $tr['last_error'] ?? '' }}">Failed</span>
        @elseif($status === 'ok')
            <span class="rounded-full bg-emerald-100 px-2 py-1 text-xs font-medium text-emerald-800">OK</span>
        @elseif($t['has_mutex'] ?? false)
            <span class="rounded-full bg-gray-200 px-2 py-1 text-xs font-medium text-gray-700">Mutex</span>
        @else
            <span class="text-gray-400">—</span>
        @endif
    </td>
    <td class="px-3 py-2 text-right">
        @if(!empty($t['runnable']) && ($can_run_now ?? false))
            <form action="{{ route('scheduler-report.run') }}" method="post" class="inline">
                @csrf
                <input type="hidden" name="task_id" value="{{ $t['id'] }}">
                <button type="submit" class="rounded-md px-3 py-1 text-xs font-semibold text-white shadow-sm" style="background: var(--sr-theme, #2563eb)">Run now</button>
            </form>
        @else
            <span class="text-xs text-gray-400">—</span>
        @endif
    </td>
</tr>
