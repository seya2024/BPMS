<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kpi_allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kpi_id')->constrained('k_p_i_s')->cascadeOnDelete();
            $table->foreignId('parent_allocation_id')->nullable()->constrained('kpi_allocations')->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('allocated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('level'); // hq, district, branch
            $table->string('period_type')->default('daily'); // daily, weekly, monthly, quarterly, annual
            $table->date('period_start');
            $table->date('period_end')->nullable();
            $table->decimal('target_value', 18, 2)->default(0);
            $table->decimal('weight_percent', 8, 2)->default(0);
            $table->string('status')->default('active'); // draft, active, closed
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index(['kpi_id', 'level', 'period_start']);
            $table->index(['district_id', 'branch_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kpi_allocations');
    }
};
