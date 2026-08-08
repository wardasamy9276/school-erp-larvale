<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('company_visions', function (Blueprint $table) {
            $table->id();
            $table->string('card_key')->unique(); // vision, mission, values
            $table->string('icon')->nullable();
            
            // النصوص بالعربية
            $table->string('title_ar');
            $table->text('desc_ar');
            $table->string('footer_ar')->nullable();

            // النصوص بالإنجليزية
            $table->string('title_en');
            $table->text('desc_en');
            $table->string('footer_en')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('company_visions');
    }
};