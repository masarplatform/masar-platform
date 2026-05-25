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
        Schema::table('skills', function (Blueprint $table) {

            // حذف الحقول القديمة
            $table->dropColumn([

                'is_final_skill',

                'has_ai_activity',

                'has_final_task'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('skills', function (Blueprint $table) {

            // إعادة الحقول عند rollback

            $table->boolean('is_final_skill')
                ->default(false);

            $table->boolean('has_ai_activity')
                ->default(false);

            $table->boolean('has_final_task')
                ->default(false);
        });
    }
};