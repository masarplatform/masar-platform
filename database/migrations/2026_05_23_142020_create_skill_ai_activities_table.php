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
        Schema::create('skill_ai_activities', function (Blueprint $table) {

            $table->id();

            // المهارة المرتبط بها النشاط
            $table->foreignId('skill_id')
                ->constrained('skills')
                ->onDelete('cascade');

            // عنوان النشاط
            $table->string('title');

            // Prompt الذكاء الاصطناعي
            $table->longText('ai_prompt');

            // تعليمات النشاط
            $table->longText('instructions')->nullable();

            // المطلوب من الطالب
            $table->longText('expected_output')->nullable();

            // نوع النشاط
            // writing / analysis / discussion / research
            $table->string('activity_type')->nullable();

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
        Schema::dropIfExists('skill_ai_activities');
    }
};