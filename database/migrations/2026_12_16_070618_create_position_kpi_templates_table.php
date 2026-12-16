<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('position_kpi_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('job_position_id')->constrained('job_positions')->cascadeOnDelete();
            $table->foreignId('kpi_id')->constrained('k_p_i_s')->cascadeOnDelete();
            $table->decimal('default_weight_percent', 8, 2)->default(0);
            $table->decimal('default_target_value', 18, 2)->nullable();
            $table->string('default_period_type')->default('daily');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->unique(['job_position_id', 'kpi_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('position_kpi_templates');
    }
};
