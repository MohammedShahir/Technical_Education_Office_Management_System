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
        Schema::create('enrollments', function (Blueprint $table) {
            $table->id();
            $table->foreignId('student_id')->constrained()->onDelete('cascade');
            $table->foreignId('specialty_id')->constrained();
            $table->foreignId('level_id')->constrained();
            $table->string('academic_year'); // السنة الدراسية مثلاً 2025/2026

            // حالة القيد
            $table->enum('status', [
                'new',
                'repeater',
                'open_registration',
                'suspended',
                'renew_suspension',
                'transferred',
                'absorbed'
            ]);

            $table->boolean('is_accepted')->default(false); // هل الطالب مقبول أم مجرد مسجل؟
            $table->date('enrollment_date')->nullable(); // تاريخ الالتحاق
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('enrollments');
    }
};
