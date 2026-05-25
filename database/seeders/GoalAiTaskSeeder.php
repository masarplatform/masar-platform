<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\GoalAiTask;

class GoalAiTaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | مهمة الذكاء الاصطناعي الأولى
        |--------------------------------------------------------------------------
        */

        GoalAiTask::create([

            'objective_id' => 1,

            'task_title' => 'تحليل مشكلة بحث باستخدام AI',

            'task_prompt' =>
                'قم بتحليل مشكلة بحث تتعلق بتأثير الذكاء الاصطناعي على التعليم الجامعي.',

            'expected_output' =>
                'كتابة تحليل مختصر يوضح عناصر المشكلة وأهميتها.',

            'ai_level' => 'advanced',

            'ai_style' => 'blended',

            'sort_order' => 1
        ]);

        /*
        |--------------------------------------------------------------------------
        | مهمة الذكاء الاصطناعي الثانية
        |--------------------------------------------------------------------------
        */

        GoalAiTask::create([

            'objective_id' => 2,

            'task_title' => 'اقتراح أداة بحث مناسبة',

            'task_prompt' =>
                'اقترح أداة بحث مناسبة لدراسة رضا الطلاب عن التعلم الإلكتروني.',

            'expected_output' =>
                'توضيح الأداة المناسبة مع شرح سبب اختيارها.',

            'ai_level' => 'advanced',

            'ai_style' => 'blended',

            'sort_order' => 1
        ]);
    }
}