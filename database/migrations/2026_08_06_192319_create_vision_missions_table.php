<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vision_missions', function (Blueprint $table) {
            $table->id();
            $table->string('image');           // مسار الصورة
            $table->string('title_ar');        // العنوان بالعربية
            $table->string('title_en');        // العنوان بالإنجليزية
            $table->text('description_ar');    // الوصف المختصر بالعربية
            $table->text('description_en');    // الوصف المختصر بالإنجليزية
            $table->longText('details_ar');    // التفاصيل الكاملة بالعربية
            $table->longText('details_en');    // التفاصيل الكاملة بالإنجليزية
            $table->string('btn_text_ar')->default('اعرف المزيد'); // نص الزر بالعربية
            $table->string('btn_text_en')->default('Learn More'); // نص الزر بالإنجليزية
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vision_missions');
    }
};