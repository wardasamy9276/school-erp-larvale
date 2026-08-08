<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
// database/migrations/xxxx_xx_xx_create_academic_stages_table.php
public function up(): void
{
    Schema::create('academic_stages', function (Blueprint $table) {
        $table->id();
        $table->string('stage_key')->unique(); // primary, preparatory, secondary
        $table->string('badge_ar');
        $table->string('badge_en');
        $table->string('title_ar');
        $table->string('title_en');
        $table->text('description_ar');
        $table->text('description_en');
        $table->json('features_ar'); // مصفوفة مميزات بالعربي
        $table->json('features_en'); // مصفوفة مميزات بالإنجليزي
        $table->string('icon')->default('🎓');
        $table->string('header_bg')->default('bg-slate-800 text-slate-100');
        $table->string('badge_bg')->default('bg-slate-700 text-amber-300');
        $table->string('accent_color')->default('text-slate-800');
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('academic_stages');
    }
};
