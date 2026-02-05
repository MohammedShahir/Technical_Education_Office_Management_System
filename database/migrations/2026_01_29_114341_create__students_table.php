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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->enum('gender', ['male', 'female']);
            $table->string('nationality')->default('Yemeni');
            $table->string('national_id')->unique()->nullable(); // الرقم الوطني
            $table->date('dob'); // تاريخ الميلاد
            $table->string('pob'); // محل الميلاد
            $table->string('qualification_type'); // نوع المؤهل
            $table->date('qualification_date'); // تاريخ المؤهل
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('province'); // المحافظة
            $table->string('district'); // المديرية
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};
