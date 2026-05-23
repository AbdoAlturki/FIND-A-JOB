<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('messages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('sender_user_id');
            $table->foreign('sender_user_id')->references('id')->on('users')->onDelete('cascade')->comment('الشخص المرسل');

            $table->unsignedBigInteger('receive_user_id');
            $table->foreign('receive_user_id')->references('id')->on('users')->onDelete('cascade')->comment('الشخص المستقبل');

            $table->string('message_content',255)->comment('محتوى الرسالة');
            $table->boolean('message_status')->default(1)->comment('حالة الرسالة');//2 محذوفة 0,تم إرسالها 1, مقروءة
            $table->timestamps();
        });
    }


    public function down(): void
    {
        Schema::dropIfExists('messages');
    }
};
