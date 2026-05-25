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
        Schema::create('user_learning_profiles', function (Blueprint $table) {

            $table->id();

            // المستخدم
            $table->foreignId('user_id')
                  ->constrained('users')
                  ->onDelete('cascade');

            // المستوى
            // beginner / intermediate / advanced
            $table->string('level');

            // النمط
            // visual / auditory / blended
            $table->string('learning_style');

            // المسار النهائي
            // advanced_visual
            $table->string('learning_path');

            // المرحلة الحالية
            $table->string('current_stage')->default('start');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_learning_profiles');
    }
};