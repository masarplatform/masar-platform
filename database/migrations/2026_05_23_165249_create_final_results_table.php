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
        Schema::create('final_results', function (Blueprint $table) {

            $table->id();

            // المستخدم
            $table->foreignId('user_id')
                ->constrained('users')
                ->onDelete('cascade');

            // درجة الاختبار البعدي
            $table->integer('post_test_score')->default(0);

            // درجة المهمة الختامية
            $table->integer('final_task_score')->default(0);

            // الدرجة النهائية
            $table->integer('final_score')->default(0);

            // حالة النجاح
            // passed / failed
            $table->string('status')->default('failed');

            // مؤهل للشهادة؟
            $table->boolean('certificate_eligible')->default(false);

            // تغذية راجعة نهائية
            $table->longText('feedback')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('final_results');
    }
};