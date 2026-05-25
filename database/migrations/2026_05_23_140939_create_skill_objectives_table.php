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
        Schema::create('skill_objectives', function (Blueprint $table) {

            $table->id();

            // المهارة التابعة لها
            $table->foreignId('skill_id')
                ->constrained('skills')
                ->onDelete('cascade');

            // عنوان الهدف
            $table->string('title');

            // النص التعليمي
            $table->longText('content_text');

            // العنصر البصري
            $table->longText('visual_content')->nullable();

            // النص الصوتي
            $table->longText('audio_text')->nullable();

            // المثال التطبيقي
            $table->longText('practical_example')->nullable();

            // ترتيب الهدف
            $table->integer('sort_order')->default(1);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skill_objectives');
    }
};