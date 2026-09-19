
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('online_classes', function (Blueprint $table) {

            // ربط المحاضرة بالكورس
            $table->foreignId('course_id')
                ->nullable()
                ->after('id')
                ->constrained('courses')
                ->nullOnDelete();

            // بيانات Google Meet
            $table->string('google_event_id')
                ->nullable()
                ->after('meeting_url');

            $table->string('google_space_name')
                ->nullable()
                ->after('google_event_id');

            // رابط الفيديو المسجل بعد المحاضرة
            $table->text('recording_url')
                ->nullable()
                ->after('google_space_name');

            $table->string('recording_provider')
                ->nullable()
                ->after('recording_url');

            // وقت نشر التسجيل
            $table->timestamp('recording_published_at')
                ->nullable()
                ->after('recording_provider');
        });
    }

    public function down(): void
    {
        Schema::table('online_classes', function (Blueprint $table) {

            $table->dropForeign([
                'course_id',
            ]);

            $table->dropColumn([
                'course_id',
                'google_event_id',
                'google_space_name',
                'recording_url',
                'recording_provider',
                'recording_published_at',
            ]);
        });
    }
};

