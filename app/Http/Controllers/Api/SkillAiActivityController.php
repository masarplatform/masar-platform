<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Skill;

class SkillAiActivityController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Skill AI Activity Page
    |--------------------------------------------------------------------------
    */

    public function show($skillId)
    {
        $skill = Skill::with([

            'aiActivities'

        ])->find($skillId);

        if (!$skill) {

            return response()->json([

                'status' => false,

                'message' => 'Skill not found'

            ], 404);
        }

        return response()->json([

            'status' => true,

            'skill' => $skill
        ]);
    }
}