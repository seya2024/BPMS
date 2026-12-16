<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('daily_performance_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('employee_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('branch_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('district_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('supervisor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('business_date');
            $table->string('status')->default('draft'); // draft, pending_supervisor, pending_district, pending_hq, final_approved, rejected_by_supervisor, rejected_by_district
            $table->timestamp('submitted_at')->nullable();
            $table->decimal('overall_score', 8, 2)->nullable();
            $table->text('employee_remarks')->nullable();
            $table->timestamps();

            $table->unique(['employee_id', 'business_date']);
            $table->index(['status', 'business_date']);
            $table->index(['branch_id', 'business_date']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('daily_performance_reports');
    }
};
