<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'grade')) {
                $table->string('grade')->nullable()->after('job_position_id');
            }
            if (!Schema::hasColumn('users', 'effective_date')) {
                $table->date('effective_date')->nullable()->after('grade');
            }
            if (!Schema::hasColumn('users', 'assigned_by')) {
                $table->foreignId('assigned_by')->nullable()->after('effective_date')->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'assigned_by')) {
                $table->dropConstrainedForeignId('assigned_by');
            }
            foreach (['effective_date','grade'] as $col) {
                if (Schema::hasColumn('users', $col)) $table->dropColumn($col);
            }
        });
    }
};
