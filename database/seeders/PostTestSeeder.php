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
        | حذف Post Test القديمة فقط
        |--------------------------------------------------------------------------
        */

        $oldQuiz = Quiz::where('type', 'post_test')->first();

        if ($oldQuiz) {

            $questionIds = QuizQuestion::where(
                'quiz_id',
                $oldQuiz->id
            )->pluck('id');

            QuizAnswer::whereIn(
                'question_id',
                $questionIds
            )->delete();

            QuizQuestion::where(
                'quiz_id',
                $oldQuiz->id
            )->delete();

            $oldQuiz->delete();
        }

        /*
        |--------------------------------------------------------------------------
        | إنشاء الاختبار البعدي
        |--------------------------------------------------------------------------
        */

        $quiz = Quiz::create([

            'title' => 'الاختبار البعدي النهائي',

            'type' => 'post_test',

            'description' =>
                'اختبار نهائي بعد إنهاء جميع المهارات'
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الأول
        |--------------------------------------------------------------------------
        */

        $question1 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' =>
                'ما الهدف الأساسي من تحديد مشكلة البحث؟',

            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' =>
                'تحديد القضية العلمية المراد دراستها',

            'is_correct' => true
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' =>
                'كتابة الخاتمة',

            'is_correct' => false
        ]);

        QuizAnswer::create([

            'question_id' => $question1->id,

            'answer' =>
                'إضافة المراجع',

            'is_correct' => false
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الثاني
        |--------------------------------------------------------------------------
        */

        $question2 = QuizQuestion::create([

            'quiz_id' => $quiz->id,

            'question' =>
                'تستخدم الاستبانة لجمع البيانات.',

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