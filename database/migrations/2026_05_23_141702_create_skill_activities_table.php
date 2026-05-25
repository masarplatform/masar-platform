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
        Schema::create('skill_activities', function (Blueprint $table) {

            $table->id();

            // المهارة المرتبط بها النشاط
            $table->foreignId('skill_id')
                ->constrained('skills')
                ->onDelete('cascade');

            // الهدف المرتبط بالنشاط
            $table->foreignId('objective_id')
                ->constrained('skill_objectives')
                ->onDelete('cascade');

            // سؤال النشاط
            $table->longText('activity_question');

            // نوع النشاط
            // multiple_choice / true_false
            $table->string('activity_type');

            // الخيارات (JSON)
            $table->json('options')->nullable();

            // الإجابة الصحيحة
            $table->string('correct_answer');

            // تعزيز الإجابة الصحيحة
            $table->longText('feedback_correct');

            // تعزيز الإجابة الخاطئة
            $table->longText('feedback_wrong');

            // ترتيب النشاط
            $table->integer('sort_order')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_activities');
    }
};