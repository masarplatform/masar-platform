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
        Schema::create('skills', function (Blueprint $table) {

            $table->id();

            // اسم المهارة
            $table->string('title');

            // وصف المهارة
            $table->text('description')->nullable();

            // المستوى
            // beginner / intermediate / advanced
            $table->string('level');

            // النمط
            // visual / auditory / blended
            $table->string('learning_style');

            // ترتيب المهارة
            $table->integer('sort_order')->default(1);

            // هل هي المهارة الأخيرة؟
            $table->boolean('is_final_skill')->default(false);

            // هل تحتوي نشاط AI؟
            $table->boolean('has_ai_activity')->default(false);

            // هل تحتوي المهمة الختامية؟
            $table->boolean('has_final_task')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('skills');
    }
};