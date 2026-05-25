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
        Schema::create('goal_ai_tasks', function (Blueprint $table) {

            $table->id();

            // الهدف المرتبط بالمهمة
            $table->foreignId('objective_id')
                ->constrained('skill_objectives')
                ->onDelete('cascade');

            // عنوان المهمة
            $table->string('task_title');

            // وصف المهمة / Prompt
            $table->longText('task_prompt');

            // المطلوب من الطالب
            $table->longText('expected_output')->nullable();

            // مستوى الذكاء الاصطناعي
            // beginner / intermediate / advanced
            $table->string('ai_level')->nullable();

            // النمط
            // visual / auditory / blended
            $table->string('ai_style')->nullable();

            // ترتيب المهمة
            $table->integer('sort_order')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('goal_ai_tasks');
    }
};