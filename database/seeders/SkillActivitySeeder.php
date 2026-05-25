<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\SkillActivity;

class SkillActivitySeeder extends Seeder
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

        SkillActivity::truncate();

        /*
        |--------------------------------------------------------------------------
        | النشاط الأول
        |--------------------------------------------------------------------------
        */

        SkillActivity::create([

            'skill_id' => 1,

            'objective_id' => 1,

            'activity_question' =>
                'ما العنصر الأساسي الذي تبدأ به مشكلة البحث؟',

            'activity_type' => 'multiple_choice',

            'options' => [

                'تحديد القضية البحثية',

                'كتابة النتائج',

                'إضافة المراجع'
            ],

            'correct_answer' => 'تحديد القضية البحثية',

            'feedback_correct' =>
                'إجابة صحيحة، تحديد القضية البحثية هو أساس مشكلة البحث.',

            'feedback_wrong' =>
                'إجابة غير صحيحة، حاول التركيز على مفهوم مشكلة البحث.',

            'sort_order' => 1
        ]);

        /*
        |--------------------------------------------------------------------------
        | النشاط الثاني
        |--------------------------------------------------------------------------
        */

        SkillActivity::create([

            'skill_id' => 1,

            'objective_id' => 2,

            'activity_question' =>
                'تستخدم الاستبانة كأداة لجمع البيانات.',

            'activity_type' => 'true_false',

            'options' => [

                'صح',

                'خطأ'
            ],

            'correct_answer' => 'صح',

            'feedback_correct' =>
                'إجابة صحيحة، الاستبانة من أشهر أدوات جمع البيانات.',

            'feedback_wrong' =>
                'إجابة غير صحيحة، الاستبانة أداة أساسية في جمع البيانات.',

            'sort_order' => 2
        ]);
    }
}