<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\UserLearningProfile;

class QuizAttemptController extends Controller
{
    // إرسال الاختبار
    public function submit(Request $request)
    {
        $score = 0;

        // جلب الاختبار
        $quiz = Quiz::find($request->quiz_id);

        if (!$quiz) {

            return response()->json([
                'status' => false,
                'message' => 'Quiz not found'
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Placement Test Logic
        |--------------------------------------------------------------------------
        */

        if ($quiz->type === 'placement') {

            // تصحيح الإجابات
            foreach ($request->answers as $answer) {

                $selectedAnswer = QuizAnswer::find($answer['answer_id']);

                if ($selectedAnswer && $selectedAnswer->is_correct) {
                    $score++;
                }
            }

            // حساب النسبة
            $totalQuestions = count($request->answers);

            $percentage = ($score / $totalQuestions) * 100;

            // تحديد المستوى
            $result = 'beginner';

            if ($percentage >= 75) {
                $result = 'advanced';
            }
            elseif ($percentage >= 50) {
                $result = 'intermediate';
            }
        }

        /*
        |--------------------------------------------------------------------------
        | VARK Logic
        |--------------------------------------------------------------------------
        */

        elseif ($quiz->type === 'vark') {

            $score = 0;

            $styles = [
                'visual' => 0,
                'auditory' => 0,
                'blended' => 0
            ];

            foreach ($request->answers as $answer) {

                $selectedAnswer = QuizAnswer::find($answer['answer_id']);

                if ($selectedAnswer && $selectedAnswer->vark_type) {

                    $styles[$selectedAnswer->vark_type]++;
                }
            }

            // استخراج النمط الأعلى
            $result = array_search(max($styles), $styles);

            $percentage = null;
        }

        /*
        |--------------------------------------------------------------------------
        | حفظ المحاولة
        |--------------------------------------------------------------------------
        */

        $attempt = QuizAttempt::create([

            'user_id' => 2,

            'quiz_id' => $quiz->id,

            'score' => $score,

            'result' => $result
        ]);

        /*
        |--------------------------------------------------------------------------
        | دمج نتائج Placement + VARK
        |--------------------------------------------------------------------------
        */

        // جلب آخر نتيجة Placement
        $placementAttempt = QuizAttempt::where('user_id', 2)

            ->whereHas('quiz', function ($query) {

                $query->where('type', 'placement');
            })

            ->latest()

            ->first();

        // جلب آخر نتيجة VARK
        $varkAttempt = QuizAttempt::where('user_id', 2)

            ->whereHas('quiz', function ($query) {

                $query->where('type', 'vark');
            })

            ->latest()

            ->first();

        // إذا وُجد الاختباران
        if ($placementAttempt && $varkAttempt) {

            $level = $placementAttempt->result;

            $style = $varkAttempt->result;

            // إنشاء المسار النهائي
            $learningPath = $level . '_' . $style;

            // حفظ أو تحديث الملف التعليمي
            UserLearningProfile::updateOrCreate(

                ['user_id' => 2],

                [
                    'level' => $level,

                    'learning_style' => $style,

                    'learning_path' => $learningPath,

                    'current_stage' => 'start'
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' => true,

            'score' => $score,

            'percentage' => $percentage,

            'level' => $result,

            'attempt' => $attempt
        ]);
    }
}