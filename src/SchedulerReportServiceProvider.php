<?php

namespace SchedulerReport\LaravelSchedulerDashboard;

use Illuminate\Console\Events\ScheduledTaskFailed;
use Illuminate\Console\Events\ScheduledTaskFinished;
use Illuminate\Console\Events\ScheduledTaskStarting;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;
use SchedulerReport\LaravelSchedulerDashboard\Console\InspectScheduleCommand;
use SchedulerReport\LaravelSchedulerDashboard\Console\RunTaskCommand;
use SchedulerReport\LaravelSchedulerDashboard\Http\Controllers\DashboardController;
use SchedulerReport\LaravelSchedulerDashboard\Http\Controllers\RunTaskController;
use SchedulerReport\LaravelSchedulerDashboard\Listeners\RecordScheduledTaskLifecycle;
use SchedulerReport\LaravelSchedulerDashboard\Support\TaskStateStore;
use SchedulerReport\LaravelSchedulerDashboard\View\Components\Panel;

class SchedulerReportServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/scheduler-report.php', 'scheduler-report');

        $this->app->singleton(TaskStateStore::class, function () {
            $c = config('scheduler-report.cache');

            return new TaskStateStore(
                (string) ($c['prefix'] ?? 'scheduler_report'),
                isset($c['store']) && $c['store'] !== '' ? (string) $c['store'] : null,
                (int) ($c['ttl_seconds'] ?? 86400 * 30)
            );
        });

        $this->app->singleton(ScheduleInspector::class, function ($app) {
            return new ScheduleInspector($app->make(TaskStateStore::class));
        });
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/scheduler-report.php' => config_path('scheduler-report.php'),
        ], 'scheduler-report-config');

        $this->publishes([
            __DIR__.'/../resources/views' => resource_path('views/vendor/scheduler-report'),
        ], 'scheduler-report-views');

        $this->loadViewsFrom(__DIR__.'/../resources/views', 'scheduler-report');

        if (method_exists($this, 'loadViewComponentsAs')) {
            $this->loadViewComponentsAs('scheduler-report', [
                Panel::class,
            ]);
        }

        if (! config('scheduler-report.enabled', true)) {
            return;
        }

        $this->commands([
            InspectScheduleCommand::class,
            RunTaskCommand::class,
        ]);

        Event::listen(ScheduledTaskStarting::class, function (ScheduledTaskStarting $e) {
            app(RecordScheduledTaskLifecycle::class)->handleStarting($e);
        });
        Event::listen(ScheduledTaskFinished::class, function (ScheduledTaskFinished $e) {
            app(RecordScheduledTaskLifecycle::class)->handleFinished($e);
        });
        Event::listen(ScheduledTaskFailed::class, function (ScheduledTaskFailed $e) {
            app(RecordScheduledTaskLifecycle::class)->handleFailed($e);
        });

        $this->registerRoutes();
    }

    protected function registerRoutes(): void
    {
        $path = trim((string) config('scheduler-report.path', 'scheduler-report'), '/');
        $middleware = config('scheduler-report.middleware', ['web']);

        Route::middleware($middleware)
            ->prefix($path)
            ->name('scheduler-report.')
            ->group(function () {
                Route::get('/', DashboardController::class)->name('index');
                Route::post('/run', RunTaskController::class)->name('run');
            });
    }
}
