<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('employee_kpi_assignments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_allocation_id')->nullable()->constrained('kpi_allocations')->nullOnDelete();
            $table->foreignId('kpi_id')->constrained('k_p_i_s')->cascadeOnDelete();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('period_type')->default('daily');
            $table->date('period_start');
            $table->date('period_end')->nullable();
            $table->decimal('target_value', 18, 2)->default(0);
            $table->decimal('weight_percent', 8, 2)->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['employee_id', 'is_active']);
            $table->index(['kpi_id', 'period_start']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('employee_kpi_assignments');
    }
};
