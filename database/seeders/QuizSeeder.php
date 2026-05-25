<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Quiz;
use App\Models\QuizQuestion;
use App\Models\QuizAnswer;

class QuizSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // إنشاء الاختبار القبلي
        $quiz = Quiz::create([
            'title' => 'Placement Test',
            'type' => 'placement',
            'description' => 'اختبار تحديد المستوى'
        ]);

        // السؤال الأول
        $question1 = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'ما المقصود بمشكلة البحث؟',
            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([
            'question_id' => $question1->id,
            'answer' => 'سؤال يحتاج إلى دراسة وتحليل',
            'is_correct' => true
        ]);

        QuizAnswer::create([
            'question_id' => $question1->id,
            'answer' => 'عنوان البحث',
            'is_correct' => false
        ]);

        QuizAnswer::create([
            'question_id' => $question1->id,
            'answer' => 'أهداف البحث',
            'is_correct' => false
        ]);

        // السؤال الثاني
        $question2 = QuizQuestion::create([
            'quiz_id' => $quiz->id,
            'question' => 'أي العناصر التالية يعد من أدوات البحث؟',
            'question_type' => 'multiple_choice'
        ]);

        QuizAnswer::create([
            'question_id' => $question2->id,
            'answer' => 'الاستبانة',
            'is_correct' => true
        ]);

        QuizAnswer::create([
            'question_id' => $question2->id,
            'answer' => 'عنوان الدراسة',
            'is_correct' => false
        ]);

        QuizAnswer::create([
            'question_id' => $question2->id,
            'answer' => 'الخاتمة',
            'is_correct' => false
        ]);
    }
}