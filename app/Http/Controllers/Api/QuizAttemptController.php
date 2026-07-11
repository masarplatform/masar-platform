<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\Quiz;
use App\Models\QuizAnswer;
use App\Models\QuizAttempt;
use App\Models\UserLearningProfile;
use App\Models\StudentProgress;

class QuizAttemptController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Submit Quiz
    |--------------------------------------------------------------------------
    */

    public function submit(Request $request)
    {
        $score = 0;

        $percentage = 0;

        /*
        |--------------------------------------------------------------------------
        | Current User
        |--------------------------------------------------------------------------
        */

        $userId = $request->user()->id;

        /*
        |--------------------------------------------------------------------------
        | Get Quiz
        |--------------------------------------------------------------------------
        */

        $quiz = Quiz::find($request->quiz_id);

        if (!$quiz) {

            return response()->json([

                'status' => false,

                'message' => 'Quiz not found'

            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Correct Answers
        |--------------------------------------------------------------------------
        */

        foreach ($request->answers as $answer) {

            $selectedAnswer = QuizAnswer::find(
                $answer['answer_id']
            );

            if (
                $selectedAnswer &&
                $selectedAnswer->is_correct
            ) {
                $score++;
            }
        }

        /*
        |--------------------------------------------------------------------------
        | Calculate Percentage
        |--------------------------------------------------------------------------
        */

        $totalQuestions = count(
            $request->answers
        );

        $percentage = $totalQuestions > 0
            ? ($score / $totalQuestions) * 100
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Placement Quiz
        |--------------------------------------------------------------------------
        */

        if ($quiz->type === 'placement') {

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
        | VARK Quiz
        |--------------------------------------------------------------------------
        */

        elseif ($quiz->type === 'vark') {

            $styles = [

                'visual' => 0,

                'auditory' => 0,

                'blended' => 0
            ];

            foreach ($request->answers as $answer) {

                $selectedAnswer = QuizAnswer::find(
                    $answer['answer_id']
                );

                if (
                    $selectedAnswer &&
                    $selectedAnswer->vark_type
                ) {

                    $styles[
                        $selectedAnswer->vark_type
                    ]++;
                }
            }

            $result = array_search(

                max($styles),

                $styles
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Skill Quiz
        |--------------------------------------------------------------------------
        */

        elseif ($quiz->type === 'post_test') {

          $result = $percentage >= 60
        ? 'passed'
        : 'failed';
}

        elseif ($quiz->type === 'skill_quiz') {

            $result = $percentage >= 70
                ? 'passed'
                : 'failed';

            /*
            |--------------------------------------------------------------------------
            | Update Student Progress
            |--------------------------------------------------------------------------
            */

            StudentProgress::updateOrCreate(

                [

                    'user_id' => $userId,

                    'skill_id' => $quiz->skill_id
                ],

                [

                    'progress_percentage' =>
                        $percentage,

                    'status' =>
                        $percentage >= 70
                            ? 'completed'
                            : 'in_progress',

                    'quiz_score' =>
                        $percentage,

                    'is_completed' =>
                        $percentage >= 70,

                    'completed_at' =>
                        $percentage >= 70
                            ? now()
                            : null
                ]
            );
        }

        /*
        |--------------------------------------------------------------------------
        | Save Attempt
        |--------------------------------------------------------------------------
        */

        $attempt = QuizAttempt::create([

            'user_id' => $userId,

            'quiz_id' => $quiz->id,

            'score' => $score,

            'result' => $result
        ]);

        /*
        |--------------------------------------------------------------------------
        | Placement + VARK Integration
        |--------------------------------------------------------------------------
        */

        $placementAttempt = QuizAttempt::where(

            'user_id',

            $userId

        )
        ->whereHas('quiz', function ($query) {

            $query->where(
                'type',
                'placement'
            );
        })
        ->latest()
        ->first();

        $varkAttempt = QuizAttempt::where(

            'user_id',

            $userId

        )
        ->whereHas('quiz', function ($query) {

            $query->where(
                'type',
                'vark'
            );
        })
        ->latest()
        ->first();

        /*
        |--------------------------------------------------------------------------
        | Create Learning Profile
        |--------------------------------------------------------------------------
        */

        if ($placementAttempt && $varkAttempt) {

            $level = $placementAttempt->result;

            $style = $varkAttempt->result;

            $learningPath =
                $level . '_' . $style;

            UserLearningProfile::updateOrCreate(

                [

                    'user_id' => $userId

                ],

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

            'result' => $result,

            'attempt' => $attempt
        ]);
    }
}