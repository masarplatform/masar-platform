<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;

use App\Models\StudentProgress;

class StudentProgressController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Student Progress
    |--------------------------------------------------------------------------
    */

    public function index(Request $request)
    {
        $progress = StudentProgress::with([

            'skill'

        ])
        ->where('user_id', $request->user()->id)
        ->get();

        /*
        |--------------------------------------------------------------------------
        | Completion Percentage
        |--------------------------------------------------------------------------
        */

        $totalSkills = $progress->count();

        $completedSkills = $progress
            ->where('is_completed', true)
            ->count();

        $overallProgress = $totalSkills > 0
            ? round(
                ($completedSkills / $totalSkills) * 100
            )
            : 0;

        /*
        |--------------------------------------------------------------------------
        | Response
        |--------------------------------------------------------------------------
        */

        return response()->json([

            'status' => true,

            'overall_progress' =>
                $overallProgress,

            'completed_skills' =>
                $completedSkills,

            'total_skills' =>
                $totalSkills,

            'progress' => $progress
        ]);
    }
}