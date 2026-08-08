<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('online_classes', function (Blueprint $table) {

            $table->id();

            $table->string('title_ar');
            $table->string('title_en');

            $table->text('description_ar')->nullable();
            $table->text('description_en')->nullable();


            // المدرس
            $table->string('teacher_name');


            // رابط المحاضرة
            // $table->string('meeting_url');
            $table->string('meeting_url')->nullable();

            // وقت البداية
            $table->dateTime('start_time');


            // وقت النهاية
            $table->dateTime('end_time');


            // الحالة
            $table->enum('status',[
                'upcoming',
                'live',
                'finished'
            ])->default('upcoming');


            $table->timestamps();

        });
    }


    public function down(): void
    {
        Schema::dropIfExists('online_classes');
    }
};