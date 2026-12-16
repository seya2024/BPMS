<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_performance_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('daily_performance_report_id')->constrained('daily_performance_reports')->cascadeOnDelete();
            $table->foreignId('employee_kpi_assignment_id')->nullable()->constrained('employee_kpi_assignments')->nullOnDelete();
            $table->foreignId('kpi_id')->constrained('k_p_i_s')->cascadeOnDelete();
            $table->decimal('target_value', 18, 2)->default(0);
            $table->decimal('actual_value', 18, 2)->default(0);
            $table->decimal('achievement_percent', 8, 2)->default(0);
            $table->decimal('weighted_score', 8, 2)->default(0);
            $table->string('transaction_reference')->nullable();
            $table->text('remarks')->nullable();
            $table->timestamps();

            $table->index(['daily_performance_report_id', 'kpi_id'], 'daily_perf_items_report_kpi_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_performance_items');
    }
};
