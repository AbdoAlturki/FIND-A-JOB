<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('Announcements', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            $table->unsignedBigInteger('specialization_id');
            $table->foreign('specialization_id')->references('id')->on('specializations')->onDelete('cascade');

            $table->boolean('announcement_status')->comment('حالة الاعلان')->default(0);  //3مفعل1 ,معلق 0, مرفوض2 , محذوف
            $table->string('announcement_name',50)->comment('عنوان أو إسم الاعلان');
            $table->boolean('work_environment')->comment('بيئة العمل');  //مكتبي=1  عن بعد=0, ايا كان=2
            $table->string('work_place',50)->comment('مكان العمل')->nullable();  //مكان العمل للوظيفة  المطلوبة أو الحالية
            $table->string('work_details',50)->comment('تفاصيل العمل')->nullable();
            $table->string('skill_experience',50)->comment(' المهارة والخبرة المكتسبة/المطلوبة')->nullable(); //تم تبديلها بCV
            $table->string('picture_path',150)->comment('مسار الصورة')->nullable();//قابلية التعديل
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('Announcements');
    }
};
