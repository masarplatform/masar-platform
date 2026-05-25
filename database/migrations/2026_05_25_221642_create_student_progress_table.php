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
        Schema::create('student_progress', function (Blueprint $table) {

            $table->id();

            /*
            |--------------------------------------------------------------------------
            | User
            |--------------------------------------------------------------------------
            */

            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | Skill
            |--------------------------------------------------------------------------
            */

            $table->foreignId('skill_id')
                ->constrained('skills')
                ->onDelete('cascade');

            /*
            |--------------------------------------------------------------------------
            | Progress Percentage
            |--------------------------------------------------------------------------
            */

            $table->integer('progress_percentage')
                ->default(0);

            /*
            |--------------------------------------------------------------------------
            | Completion Status
            |--------------------------------------------------------------------------
            | not_started
            | in_progress
            | completed
            */

            $table->string('status')
                ->default('not_started');

            /*
            |--------------------------------------------------------------------------
            | Quiz Score
            |--------------------------------------------------------------------------
            */

            $table->integer('quiz_score')
                ->nullable();

            /*
            |--------------------------------------------------------------------------
            | Is Skill Completed?
            |--------------------------------------------------------------------------
            */

            $table->boolean('is_completed')
                ->default(false);

            /*
            |--------------------------------------------------------------------------
            | Completed At
            |--------------------------------------------------------------------------
            */

            $table->timestamp('completed_at')
                ->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('student_progress');
    }
};