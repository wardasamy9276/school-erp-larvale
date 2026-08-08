<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lms_system_sections', function (Blueprint $table) {
            $table->id();
            $table->string('role'); // 'teacher', 'student', or 'parent'
            $table->string('icon'); // الأيقونة أو الرمز التعبيري
            $table->string('title_ar');
            $table->string('title_en');
            $table->text('desc_ar');
            $table->text('desc_en');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lms_system_sections');
    }
};