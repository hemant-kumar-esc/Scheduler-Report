<?php

namespace SchedulerReport\LaravelSchedulerDashboard\Http\Controllers;

use Illuminate\Routing\Controller;
use SchedulerReport\LaravelSchedulerDashboard\ScheduleInspector;

class DashboardController extends Controller
{
    public function __invoke(ScheduleInspector $inspector)
    {
        $tasks = $inspector->tasksWithTracker();
        $ui = config('scheduler-report.ui');

        return view('scheduler-report::dashboard', compact('tasks', 'ui'));
    }
}
