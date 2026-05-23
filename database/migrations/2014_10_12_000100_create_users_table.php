<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            // Uncomment and adjust the role_id foreign key if necessary
            $table->unsignedBigInteger('role_id');
            // $table->foreign('role_id')->references('id')->on('roles')->onDelete('cascade');
            $table->string('name', 100);
            $table->string('user_name', 50)->unique();
            $table->string('password');
            $table->string('email', 100)->unique()->comment('البريد الإلكتروني');
            $table->timestamp('email_verified_at')->nullable();
            $table->string('location', 60)->comment('الموقع أو العنوان');
            $table->string('phone_number', 15)->comment('رقم الهاتف')->nullable();
            $table->date('date')->comment('تاريخ الإنشاء أو تاريخ الميلاد');
            $table->boolean('account_status')->default(1)->comment('حالة الحساب: 0 = غير مفعل, 1 = مفعل');
            $table->string('picture_path', 150)->comment('مسار الصورة')->nullable();
            $table->string('file_path', 150)->comment('مسار الملف')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
    }
};
