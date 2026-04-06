<?php

namespace SchedulerReport\LaravelSchedulerDashboard\View\Components;

use Illuminate\View\Component;
use SchedulerReport\LaravelSchedulerDashboard\ScheduleInspector;

class Panel extends Component
{
    public function __construct(
        public ?string $title = null
    ) {}

    public function render()
    {
        if (! config('scheduler-report.enabled', true)) {
            return '';
        }

        $inspector = app(ScheduleInspector::class);
        $tasks = $inspector->tasksWithTracker();
        $ui = config('scheduler-report.ui');

        return view('scheduler-report::components.panel', [
            'tasks' => $tasks,
            'ui' => $ui,
            'title' => $this->title ?? 'Scheduled tasks',
        ]);
    }
}
