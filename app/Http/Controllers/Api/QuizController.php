<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Quiz;

class QuizController extends Controller
{
    // جلب اختبار كامل
    public function show($id)
    {
        $quiz = Quiz::with([
            'questions.answers'
        ])->find($id);

        if (!$quiz) {

            return response()->json([
                'status' => false,
                'message' => 'Quiz not found'
            ], 404);
        }

        return response()->json([

            'status' => true,

            'quiz' => $quiz
        ]);
    }

    // جلب الملف التعليمي للمستخدم
    public function profile()
    {
        $profile = \App\Models\UserLearningProfile::where('user_id', 2)
            ->latest()
            ->first();

        if (!$profile) {

            return response()->json([
                'status' => false,
                'message' => 'Profile not found'
            ], 404);
        }

        return response()->json([

            'status' => true,

            'profile' => $profile
        ]);
    }
}