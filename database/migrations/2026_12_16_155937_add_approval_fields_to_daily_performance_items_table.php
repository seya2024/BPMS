<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('daily_performance_items', function (Blueprint $table) {
            if (!Schema::hasColumn('daily_performance_items', 'status')) {
                $table->string('status')->default('pending_supervisor')->after('remarks');
            }
            if (!Schema::hasColumn('daily_performance_items', 'approved_by')) {
                $table->foreignId('approved_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('daily_performance_items', 'approved_at')) {
                $table->timestamp('approved_at')->nullable()->after('approved_by');
            }
            if (!Schema::hasColumn('daily_performance_items', 'approval_comment')) {
                $table->text('approval_comment')->nullable()->after('approved_at');
            }
        });
    }

    public function down(): void
    {
        Schema::table('daily_performance_items', function (Blueprint $table) {
            foreach (['approval_comment','approved_at'] as $col) {
                if (Schema::hasColumn('daily_performance_items', $col)) $table->dropColumn($col);
            }
            if (Schema::hasColumn('daily_performance_items', 'approved_by')) {
                $table->dropConstrainedForeignId('approved_by');
            }
            if (Schema::hasColumn('daily_performance_items', 'status')) $table->dropColumn('status');
        });
    }
};
