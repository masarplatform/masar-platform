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
        Schema::table('quizzes', function (Blueprint $table) {

            // ربط الاختبار بالمهارة
            $table->foreignId('skill_id')
                ->nullable()
                ->after('id')
                ->constrained('skills')
                ->nullOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quizzes', function (Blueprint $table) {

            $table->dropForeign(['skill_id']);

            $table->dropColumn('skill_id');
        });
    }
};