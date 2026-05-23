<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('job_seeker_id');
            $table->foreign('job_seeker_id')->references('id')->on('job_sekeers')->onDelete('cascade');

            $table->unsignedBigInteger('announcement_id');
            $table->foreign('announcement_id')->references('id')->on('announcements')->onDelete('cascade');

            $table->boolean('order_status')->comment('حالة الطلب')->default(3);//  لم تحدد بعد3  ,قبول مبدئي 1 ,0 رفض الطلب ,قبول نهائي2
            $table->boolean('interview_type')->comment('نوع المقابلة')->default(-1);// عن بعد , مقابلة شخصية
            $table->string('details',200)->comment('التفاصيل')->nullable(); //أي إضافة يرغب الباحث في إرسالها
            $table->boolean('is_active')->comment('هل مفعل')->default(1);// 1=غيرمفعل=0  مفعل
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
