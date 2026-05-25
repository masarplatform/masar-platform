<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\UserLearningProfile;
use App\Models\Skill;

class SkillController extends Controller
{
    // جلب المهارات الخاصة بالمستخدم
    public function mySkills()
    {
        // جلب الملف التعليمي
        $profile = UserLearningProfile::where('user_id', 2)
            ->latest()
            ->first();

        if (!$profile) {

            return response()->json([
                'status' => false,
                'message' => 'Learning profile not found'
            ], 404);
        }

        /*
        |--------------------------------------------------------------------------
        | Prototype Logic
        |--------------------------------------------------------------------------
        | إذا كان المستوى advanced
        | يتم التحويل تلقائيًا إلى blended
        */

        $style = $profile->learning_style;

        if ($profile->level === 'advanced') {
            $style = 'blended';
        }

        // جلب المهارات
        $skills = Skill::where('level', $profile->level)
            ->where('learning_style', $style)
            ->orderBy('sort_order')
            ->get();

        return response()->json([

            'status' => true,

            'learning_path' => $profile->level . '_' . $style,

            'skills' => $skills
        ]);
    }
}