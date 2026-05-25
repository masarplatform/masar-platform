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
        Schema::create('quiz_answers', function (Blueprint $table) {

            $table->id();

            // السؤال التابع له الجواب
            $table->foreignId('question_id')
                  ->constrained('quiz_questions')
                  ->onDelete('cascade');

            // نص الإجابة
            $table->text('answer');

            // هل الإجابة صحيحة؟
            $table->boolean('is_correct')->default(false);

            // خاص باختبار VARK
            // visual / auditory / reading / kinesthetic
            $table->string('vark_type')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quiz_answers');
    }
};