
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('recorded_videos', function (Blueprint $table) {
            $table->id();

            $table->foreignId('course_id')
                ->nullable()
                ->constrained('courses')
                ->nullOnDelete();

            $table->string('title_ar');
            $table->string('title_en')->nullable();

            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();

            /*
             * رابط الفيديو:
             * YouTube
             * Google Drive
             * Storage
             * أي Video CDN
             */
            $table->text('video_url');

            $table->string('thumbnail_url')->nullable();

            $table->integer('duration_minutes')->nullable();

            $table->integer('sort_order')->default(0);

            $table->boolean('is_published')->default(true);

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('recorded_videos');
    }
};

