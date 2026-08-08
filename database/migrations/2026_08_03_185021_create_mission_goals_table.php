<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mission_goals', function (Blueprint $table) {
            $table->id();

            $table->foreignId('mission_id')
                ->constrained()
                ->cascadeOnDelete();

            $table->integer('sort_order');

            $table->string('number');

            $table->string('title_ar');
            $table->string('title_en');

            $table->text('description_ar');
            $table->text('description_en');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('mission_goals');
    }
};