<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('job_sekeers', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            //سبب نل هو عند اضافة مستخدم جديد يجب ان يتم اخالهم نل
            // $table->Integer('order_count')->comment('عدد الطلبات')->nullable();
            $table->boolean('health_status')->comment('الحالة الصحية')->nullable();//سليم= 1 معاق =0 
            $table->string('disability_type',50)->comment('نوع الاعاقة')->nullable();
            $table->timestamps();
        });
    }

    
    public function down(): void
    {
        Schema::dropIfExists('job_sekeers');
    }
};
