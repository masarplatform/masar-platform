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
        Schema::create('certificates', function (Blueprint $table) {

            $table->id();

            // المستخدم
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // النتيجة النهائية المرتبطة بالشهادة
            $table->foreignId('final_result_id')
                ->constrained('final_results')
                ->onDelete('cascade');

            // كود التحقق
            $table->string('certificate_code')->unique();

            // عنوان الشهادة
            $table->string('certificate_title');

            // المستوى
            $table->string('level');

            // النمط
            $table->string('learning_style');

            // الدرجة النهائية
            $table->integer('final_score');

            // تاريخ الإصدار
            $table->timestamp('issued_at')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('certificates');
    }
};