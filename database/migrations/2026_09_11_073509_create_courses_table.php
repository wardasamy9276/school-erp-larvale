<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('courses', function (Blueprint $table) {
            $table->id();

            $table->string('course_id')->unique();

            $table->string('title');
            $table->string('category');

            $table->text('description')->nullable();

            // Instructor
            $table->string('instructor_name');
            $table->string('instructor_role')->nullable();
            $table->text('instructor_avatar')->nullable();

            // Course information
            $table->string('duration')->nullable();
            $table->unsignedInteger('lessons_count')->default(0);
            $table->unsignedInteger('students_count')->default(0);

            $table->decimal('rating', 3, 1)->default(0);

            $table->string('price')->nullable();

            $table->text('image')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('courses');
    }
};