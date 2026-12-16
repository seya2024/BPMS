<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('working_calendars', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('branch_id')->nullable()->constrained('branches')->nullOnDelete();
            $table->string('calendar_type')->default('gregorian'); // gregorian|ethiopian
            $table->json('weekend_days')->nullable(); // ["sunday"] etc
            $table->boolean('is_default')->default(false);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('working_calendar_holidays', function (Blueprint $table) {
            $table->id();
            $table->foreignId('working_calendar_id')->constrained('working_calendars')->cascadeOnDelete();
            $table->date('holiday_date');
            $table->string('name')->nullable();
            $table->boolean('is_recurring')->default(false);
            $table->timestamps();
            $table->unique(['working_calendar_id', 'holiday_date'], 'wcal_holiday_unique');
        });

        Schema::table('kpi_allocations', function (Blueprint $table) {
            if (!Schema::hasColumn('kpi_allocations', 'distribution_method')) {
                $table->string('distribution_method')->default('equal')->after('status');
            }
            if (!Schema::hasColumn('kpi_allocations', 'distribution_config')) {
                $table->json('distribution_config')->nullable()->after('distribution_method');
            }
        });
    }

    public function down(): void
    {
        Schema::table('kpi_allocations', function (Blueprint $table) {
            if (Schema::hasColumn('kpi_allocations', 'distribution_config')) {
                $table->dropColumn('distribution_config');
            }
            if (Schema::hasColumn('kpi_allocations', 'distribution_method')) {
                $table->dropColumn('distribution_method');
            }
        });
        Schema::dropIfExists('working_calendar_holidays');
        Schema::dropIfExists('working_calendars');
    }
};
