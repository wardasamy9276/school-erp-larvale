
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


            // المحاضرة
            $table->foreignId('online_class_id')
            ->constrained()
            ->cascadeOnDelete();


            // الطالب
            $table->string('student_name');


            // وقت الدخول
            $table->dateTime('joined_at')
            ->nullable();


            // وقت الخروج
            $table->dateTime('left_at')
            ->nullable();


            // حضر ام لا
            $table->boolean('attended')
            ->default(false);


            $table->timestamps();


        });

    }


    public function down(): void
    {
        Schema::dropIfExists('online_class_attendances');
    }

};