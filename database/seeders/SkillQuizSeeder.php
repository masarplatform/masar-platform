<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class SkillQuizSeeder extends Seeder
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

        QuizAnswer::truncate();

        QuizQuestion::truncate();

        Quiz::truncate();

        /*
        |--------------------------------------------------------------------------
        | إنشاء اختبار المهارة
        |--------------------------------------------------------------------------
        */

        $quiz = Quiz::create([

            // ربط الاختبار بالمهارة
            'skill_id' => 1,

            // عنوان الاختبار
            'title' => 'اختبار المهارة الأولى',

            // نوع الاختبار
            'type' => 'skill_quiz',

            // وصف الاختبار
            'description' => 'اختبار خاص بالمهارة'
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الأول
        |--------------------------------------------------------------------------
        */

        $question1 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' => 'ما أول خطوة في إعداد مشكلة البحث؟',

            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' => 'تحديد المشكلة بدقة',

            'is_correct' => true
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' => 'كتابة الخاتمة',

            'is_correct' => false
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' => 'إضافة المراجع',

            'is_correct' => false
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الثاني
        |--------------------------------------------------------------------------
        */

        $question2 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' => 'أي الأدوات التالية تستخدم لجمع البيانات؟',

            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([

            'question_id' => $question2->id,

            'answer' => 'الاستبانة',

            'is_correct' => true
        ]);

        QuizAnswer::create([

            'question_id' => $question2->id,

            'answer' => 'عنوان البحث',

            'is_correct' => false
        ]);

        QuizAnswer::create([

            'question_id' => $question2->id,

            'answer' => 'الخاتمة',

            'is_correct' => false
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الثالث (صح / خطأ)
        |--------------------------------------------------------------------------
        */

        $question3 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' => 'تعد الاستبانة من أدوات جمع البيانات.',

            'question_type' => 'true_false'
        ]);

        QuizAnswer::create([

            'question_id' => $question3->id,

            'answer' => 'صح',

            'is_correct' => true
        ]);

        QuizAnswer::create([

            'question_id' => $question3->id,

            'answer' => 'خطأ',

            'is_correct' => false
        ]);
    }
}