<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Models;

use Illuminate\Database\Eloquent\Model;

class TaskRun extends Model
{
    protected $table = 'scheduler_report_task_runs';

    protected $fillable = [
        'task_id',
        'command',
        'status',
        'last_run_at',
        'last_duration_ms',
        'last_error',
        'started_at',
    ];

    protected $casts = [
        'last_run_at' => 'datetime',
        'last_duration_ms' => 'integer',
        'started_at' => 'float',
    ];
}
