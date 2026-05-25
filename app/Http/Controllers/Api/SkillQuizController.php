<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Quiz;

use App\Http\Resources\QuizResource;

class SkillQuizController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Skill Quiz Page
    |--------------------------------------------------------------------------
    */

    public function show($skillId)
    {
        $quiz = Quiz::with([

            'questions.answers'

        ])
        ->where('skill_id', $skillId)
        ->where('type', 'skill_quiz')
        ->first();

        if (!$quiz) {

            return response()->json([

                'status' => false,

                'message' => 'Skill quiz not found'

            ], 404);
        }

        return response()->json([

            'status' => true,

            'quiz' => new QuizResource($quiz)
        ]);
    }
}