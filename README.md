# Laravel scheduler dashboard

Composer package for Laravel 10+ / 11: a readable **scheduler report** (cron, next run, last run, duration, running state), optional **Run now** for Artisan tasks, and a **Blade panel** you can drop into any layout.

## Install

1. Require the package (path or VCS until published):

   ```bash
   composer require scheduler-report/laravel-scheduler-dashboard
   ```

   For a local path:

   ```json
   "repositories": [{ "type": "path", "url": "../scheduler-report" }],
   "require": { "scheduler-report/laravel-scheduler-dashboard": "*" }
   ```

2. Publish configuration (optional):

   ```bash
   php artisan vendor:publish --tag=scheduler-report-config
   ```

3. Ensure the app scheduler runs on cron (so tasks and tracking stay accurate):

   ```cron
   * * * * * cd /path/to/project && php artisan schedule:run >> /dev/null 2>&1
   ```

## Configuration

Key options in `config/scheduler-report.php` (or `.env`):

| Goal | Setting |
|------|--------|
| URL path | `SCHEDULER_REPORT_PATH` (default `scheduler-report`) |
| Middleware | `SCHEDULER_REPORT_MIDDLEWARE` (default `web`; add `auth` for staff-only) |
| Bootstrap vs Tailwind | `SCHEDULER_REPORT_UI=bootstrap` or `tailwind` |
| Theme colour | `SCHEDULER_REPORT_THEME` (hex or CSS colour) |
| Disable UI | `SCHEDULER_REPORT_ENABLED=false` |
| Run now in selected envs only | `SCHEDULER_REPORT_RUN_NOW_ENVS=local,staging` (omit for all) |

Set `SCHEDULER_REPORT_INCLUDE_ASSETS=false` if your layout already loads Bootstrap or Tailwind.

## Usage

**Full page:** open `/scheduler-report` (or your configured path).

**Embedded panel** in a Blade layout:

```blade
<x-scheduler-report::panel title="Cron jobs" />
```

Tracking hooks into Laravel’s `ScheduledTaskStarting`, `ScheduledTaskFinished`, and `ScheduledTaskFailed` events automatically—no changes inside each scheduled task.

**Run now** only appears for tasks backed by Artisan (not closures). It runs `php artisan …` in a subprocess with a disabled timeout.

## Publish views

```bash
php artisan vendor:publish --tag=scheduler-report-views
```

Customise under `resources/views/vendor/scheduler-report`.

## Requirements

PHP 8.1+, Laravel 10 or 11, cache driver configured for storing run metadata.
