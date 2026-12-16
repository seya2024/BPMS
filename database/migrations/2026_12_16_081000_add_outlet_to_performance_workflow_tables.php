<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('outlets', function (Blueprint $table) {
            $table->index(['branch_id', 'code'], 'outlets_branch_code_index');
        });

        // Sub-branch/outlet records use the same code as their main branch.
        // Correlated subquery keeps this portable (SQLite does not allow joined UPDATE SET targets).
        DB::table('outlets')
            ->whereNull('code')
            ->update(['code' => DB::raw('(select branches.code from branches where branches.id = outlets.branch_id)')]);

        DB::table('outlets')
            ->where('code', '')
            ->update(['code' => DB::raw('(select branches.code from branches where branches.id = outlets.branch_id)')]);

        Schema::table('daily_performance_reports', function (Blueprint $table) {
            $table->foreignId('outlet_id')->nullable()->after('branch_id')->constrained('outlets')->nullOnDelete();
            $table->index(['outlet_id', 'business_date'], 'dpr_outlet_business_date_index');
        });

        Schema::table('kpi_allocations', function (Blueprint $table) {
            $table->foreignId('outlet_id')->nullable()->after('branch_id')->constrained('outlets')->nullOnDelete();
            $table->string('working_unit_type')->nullable()->after('outlet_id');
            $table->index(['branch_id', 'outlet_id'], 'ka_branch_outlet_index');
        });

        Schema::table('employee_kpi_assignments', function (Blueprint $table) {
            $table->foreignId('outlet_id')->nullable()->after('branch_id')->constrained('outlets')->nullOnDelete();
            $table->string('working_unit_type')->nullable()->after('outlet_id');
            $table->index(['branch_id', 'outlet_id'], 'eka_branch_outlet_index');
        });
    }

    public function down(): void
    {
        Schema::table('employee_kpi_assignments', function (Blueprint $table) {
            $table->dropIndex('eka_branch_outlet_index');
            $table->dropConstrainedForeignId('outlet_id');
            $table->dropColumn('working_unit_type');
        });

        Schema::table('kpi_allocations', function (Blueprint $table) {
            $table->dropIndex('ka_branch_outlet_index');
            $table->dropConstrainedForeignId('outlet_id');
            $table->dropColumn('working_unit_type');
        });

        Schema::table('daily_performance_reports', function (Blueprint $table) {
            $table->dropIndex('dpr_outlet_business_date_index');
            $table->dropConstrainedForeignId('outlet_id');
        });

        Schema::table('outlets', function (Blueprint $table) {
            $table->dropIndex('outlets_branch_code_index');
        });
    }
};
