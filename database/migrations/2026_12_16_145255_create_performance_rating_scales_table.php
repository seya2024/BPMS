<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('performance_rating_scales', function (Blueprint $table) {
            $table->id();
            $table->string('label');
            $table->decimal('min_percent', 8, 2);
            $table->decimal('max_percent', 8, 2)->nullable(); // null = no upper limit
            $table->string('color')->default('#475569');
            $table->string('bg_color')->default('#f1f5f9');
            $table->string('border_color')->default('#e2e8f0');
            $table->unsignedInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        DB::table('performance_rating_scales')->insert([
            ['label' => 'Outstanding', 'min_percent' => 110, 'max_percent' => null, 'color' => '#166534', 'bg_color' => '#ecfdf5', 'border_color' => '#86efac', 'sort_order' => 1, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Excellent', 'min_percent' => 100, 'max_percent' => 109.99, 'color' => '#1d4ed8', 'bg_color' => '#eff6ff', 'border_color' => '#93c5fd', 'sort_order' => 2, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Good', 'min_percent' => 80, 'max_percent' => 99.99, 'color' => '#15803d', 'bg_color' => '#f0fdf4', 'border_color' => '#bbf7d0', 'sort_order' => 3, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Needs Improvement', 'min_percent' => 60, 'max_percent' => 79.99, 'color' => '#b45309', 'bg_color' => '#fffbeb', 'border_color' => '#fde68a', 'sort_order' => 4, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
            ['label' => 'Poor', 'min_percent' => 0, 'max_percent' => 59.99, 'color' => '#b91c1c', 'bg_color' => '#fef2f2', 'border_color' => '#fecaca', 'sort_order' => 5, 'is_active' => true, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('performance_rating_scales');
    }
};
