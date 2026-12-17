<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            if (!Schema::hasColumn('permissions', 'module')) {
                $table->string('module')->nullable()->after('display_name')->index();
            }
        });

        DB::table('permissions')->orderBy('id')->chunkById(200, function ($rows) {
            foreach ($rows as $row) {
                $name = (string) $row->name;
                $module = Str::contains($name, '.') ? Str::before($name, '.') : 'general';
                DB::table('permissions')->where('id', $row->id)->update(['module' => $module]);
            }
        });
    }

    public function down(): void
    {
        Schema::table('permissions', function (Blueprint $table) {
            if (Schema::hasColumn('permissions', 'module')) {
                $table->dropColumn('module');
            }
        });
    }
};
