<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\StudentProgress;

class StudentProgressSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | تنظيف البيانات القديمة
        |--------------------------------------------------------------------------
        */

        StudentProgress::truncate();

        /*
        |--------------------------------------------------------------------------
        | المهارة الأولى
        |--------------------------------------------------------------------------
        */

        StudentProgress::create([

            'user_id' => 3,

            'skill_id' => 1,

            'progress_percentage' => 100,

            'status' => 'completed',

            'quiz_score' => 95,

            'is_completed' => true,

            'completed_at' => now()
        ]);
    }
}