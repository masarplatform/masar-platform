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
        Schema::create('final_tasks', function (Blueprint $table) {

            $table->id();

            // عنوان المهمة
            $table->string('title');

            // وصف المهمة
            $table->longText('description');

            // تعليمات المهمة
            $table->longText('instructions')->nullable();

            // المطلوب من الطالب
            $table->longText('expected_output')->nullable();

            // معايير التقييم
            $table->longText('evaluation_criteria')->nullable();

            // المستوى
            // beginner / intermediate / advanced
            $table->string('level');

            // النمط
            // visual / auditory / blended
            $table->string('learning_style');

            // نوع المهمة
            // writing / project / research / analysis
            $table->string('task_type')->nullable();

            // درجة الاجتياز
            $table->integer('passing_score')->default(70);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('final_tasks');
    }
};