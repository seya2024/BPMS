<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_approvals', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_performance_report_id')->constrained('daily_performance_reports')->cascadeOnDelete();
            $table->foreignId('acted_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('level'); // supervisor, district, hq
            $table->string('action'); // submitted, approved, rejected
            $table->string('from_status')->nullable();
            $table->string('to_status');
            $table->text('comments')->nullable();
            $table->timestamp('acted_at')->nullable();
            $table->timestamps();

            $table->index(['daily_performance_report_id', 'level'], 'perf_approvals_report_level_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_approvals');
    }
};
