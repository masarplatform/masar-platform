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
        Schema::table('final_tasks', function (Blueprint $table) {

            $table->string('submission_file')
                ->nullable();

            $table->string('submission_link')
                ->nullable();

            $table->integer('score')
                ->nullable();

            $table->enum('status', [

                'pending',

                'submitted',

                'reviewed'

            ])->default('pending');

            $table->text('feedback')
                ->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('final_tasks', function (Blueprint $table) {

            $table->dropColumn([

                'submission_file',

                'submission_link',

                'score',

                'status',

                'feedback'
            ]);
        });
    }
};