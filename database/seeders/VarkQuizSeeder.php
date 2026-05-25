<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class VarkQuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء اختبار VARK
        $quiz = Quiz::create([
            'title' => 'VARK Test',
            'type' => 'vark',
            'description' => 'اختبار تحديد النمط التعليمي'
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الأول
        |--------------------------------------------------------------------------
        */

        $question1 = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'كيف تفضل تعلم معلومة جديدة؟',
            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([
            'question_id' => $question1->id,
            'answer' => 'مشاهدة صور ومخططات',
            'vark_type' => 'visual'
        ]);

        QuizAnswer::create([
            'question_id' => $question1->id,
            'answer' => 'الاستماع لشرح صوتي',
            'vark_type' => 'auditory'
        ]);

        QuizAnswer::create([
            'question_id' => $question1->id,
            'answer' => 'التجربة والتطبيق العملي',
            'vark_type' => 'blended'
        ]);

        /*
        |--------------------------------------------------------------------------
        | السؤال الثاني
        |--------------------------------------------------------------------------
        */

        $question2 = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'عند شرح فكرة معقدة لك، ماذا تفضل؟',
            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([
            'question_id' => $question2->id,
            'answer' => 'رسم توضيحي',
            'vark_type' => 'visual'
        ]);

        QuizAnswer::create([
            'question_id' => $question2->id,
            'answer' => 'شرح صوتي مباشر',
            'vark_type' => 'auditory'
        ]);

        QuizAnswer::create([
            'question_id' => $question2->id,
            'answer' => 'تجربة عملية',
            'vark_type' => 'blended'
        ]);
    }
}