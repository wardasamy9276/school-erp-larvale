<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('missions', function (Blueprint $table) {
            $table->id();

            $table->string('badge_ar');
            $table->string('badge_en');

            $table->string('title_ar');
            $table->string('title_en');

            $table->text('intro_ar');
            $table->text('intro_en');

            $table->text('intro_second_ar')->nullable();
            $table->text('intro_second_en')->nullable();

            $table->text('intro_third_ar')->nullable();
            $table->text('intro_third_en')->nullable();

            $table->string('goals_title_ar');
            $table->string('goals_title_en');

            $table->string('impact_badge_ar');
            $table->string('impact_badge_en');

            $table->string('impact_title_ar');
            $table->string('impact_title_en');

            $table->text('impact_paragraph_ar');
            $table->text('impact_paragraph_en');

            $table->string('vision_badge_ar');
            $table->string('vision_badge_en');

            $table->string('vision_title_ar');
            $table->string('vision_title_en');

            $table->text('vision_paragraph_ar');
            $table->text('vision_paragraph_en');

            $table->text('closing_ar');
            $table->text('closing_en');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('missions');
    }
};