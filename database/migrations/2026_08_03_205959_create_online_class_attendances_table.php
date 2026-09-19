<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_class_attendances', function (Blueprint $table) {
            $table->id();

            $table->foreignId('online_class_id')
                ->constrained('online_classes')
                ->cascadeOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();

            $table->string('student_name');

            $table->timestamp('joined_at')->nullable();
            $table->timestamp('left_at')->nullable();

            $table->boolean('attended')->default(false);

            $table->timestamps();

            $table->unique(
                ['online_class_id', 'user_id'],
                'online_class_user_unique'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('online_class_attendances');
    }
};