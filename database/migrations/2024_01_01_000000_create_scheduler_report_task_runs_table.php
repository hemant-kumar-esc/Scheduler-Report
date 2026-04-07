<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scheduler_report_task_runs', function (Blueprint $table) {
            $table->id();
            $table->string('task_id', 64)->unique();
            $table->string('command')->nullable();
            $table->string('status', 20)->default('pending');
            $table->timestamp('last_run_at')->nullable();
            $table->unsignedInteger('last_duration_ms')->nullable();
            $table->text('last_error')->nullable();
            $table->decimal('started_at', 16, 4)->nullable();
            $table->timestamps();

            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scheduler_report_task_runs');
    }
};
