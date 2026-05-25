<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Skill;

class SkillActivityController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Skill Activities Page
    |--------------------------------------------------------------------------
    */

    public function show($skillId)
    {
        $skill = Skill::with([

            'activities.objective'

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