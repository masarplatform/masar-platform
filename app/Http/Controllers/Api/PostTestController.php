<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Quiz;

class PostTestController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Post Test Page
    |--------------------------------------------------------------------------
    */

    public function show()
    {
        $quiz = Quiz::with([

            'questions.answers'

        ])
        ->where('type', 'post_test')
        ->first();

        if (!$quiz) {

            return response()->json([

                'status' => false,

                'message' => 'Post test not found'

            ], 404);
        }

        return response()->json([

            'status' => true,

            'quiz' => $quiz
        ]);
    }
}