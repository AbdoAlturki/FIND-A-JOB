<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
   
    public function up(): void
    {
        Schema::create('companies', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');

            //سبب نل هو عند اضافة مستخدم جديد يجب ان يتم اخالهم نل
            $table->string('company_domain',60)->comment('تخصص أو مجال الشركة')->nullable();
            $table->string('company_description',255)->comment('وصف الشركة')->nullable();//نل اساسي
            $table->Integer('tax_number')->comment('رقم الضريبي')->nullable();
            $table->Integer('commercial_registration_number')->comment('رقم السجل التجاري')->nullable();
            $table->timestamps();
        });
    }

  
    public function down(): void
    {
        Schema::dropIfExists('companies');
    }
};
