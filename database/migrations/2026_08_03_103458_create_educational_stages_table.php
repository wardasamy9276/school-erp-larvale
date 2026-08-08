<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('educational_stages', function (Blueprint $table) {
            $table->id();
            $table->string('stage_key')->unique();
            $table->string('badge_ar');
            $table->string('badge_en');
            $table->string('title_ar');
            $table->string('title_en');
            $table->string('subtitle_ar');
            $table->string('subtitle_en');
            $table->text('description_ar');
            $table->text('description_en');
            $table->json('features_ar');
            $table->json('features_en');
            $table->string('icon')->default('🎓');
            $table->string('color')->default('from-emerald-500 to-teal-700');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('educational_stages');
    }
};