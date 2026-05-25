<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class PostTestSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | إنشاء الاختبار البعدي للمستوى
        |--------------------------------------------------------------------------
        */

        $quiz = Quiz::create([

            // الاختبار البعدي غير مرتبط بمهارة
            'skill_id' => null,

            // عنوان الاختبار
            'title' => 'الاختبار البعدي للمستوى المتقدم',

            // نوع الاختبار
            'type' => 'post_test',

            // وصف الاختبار
            'description' => 'اختبار شامل لجميع مهارات المستوى'
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الأول
        |--------------------------------------------------------------------------
        */

        $question1 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' => 'ما الهدف الأساسي من مشكلة البحث؟',

            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' => 'تحديد قضية تحتاج إلى دراسة',

            'is_correct' => true
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' => 'كتابة المراجع',

            'is_correct' => false
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' => 'تنسيق البحث',

            'is_correct' => false
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الثاني
        |--------------------------------------------------------------------------
        */

        $question2 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' => 'تساعد أدوات البحث في جمع البيانات.',

            'question_type' => 'true_false'
        ]);

        QuizAnswer::create([

            'question_id' => $question2->id,

            'answer' => 'صح',

            'is_correct' => true
        ]);

        QuizAnswer::create([

            'question_id' => $question2->id,

            'answer' => 'خطأ',

            'is_correct' => false
        ]);
    }
}