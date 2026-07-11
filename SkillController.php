<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\UserLearningProfile;
use App\Models\Skill;
use App\Models\StudentProgress;
use Illuminate\Http\Request;

class SkillController extends Controller
{
    public function mySkills(Request $request)
    {
        $userId = $request->user()->id;

        $profile = UserLearningProfile::where('user_id', $userId)
            ->latest()
            ->first();

        if (!$profile) {
            return response()->json([
                'status' => false,
                'message' => 'Learning profile not found'
            ], 404);
        }

        // Prototype: always use blended style for advanced level
        $level = $profile->level ?? 'advanced';
        $style = 'blended'; // prototype always blended

        $skills = Skill::where('level', $level)
            ->where('learning_style', $style)
            ->orderBy('sort_order')
            ->get();

        // Prototype: mark first 6 skills as completed, last one active
        $progress = StudentProgress::where('user_id', $userId)->get()->keyBy('skill_id');

        $skillsWithStatus = $skills->map(function ($skill, $index) use ($progress, $skills) {
            $isLast = $index === $skills->count() - 1;
            $p = $progress->get($skill->id);
            return array_merge($skill->toArray(), [
                'prototype_status' => $isLast ? 'active' : 'completed_prototype',
                'is_completed' => $p ? (bool)$p->is_completed : false,
            ]);
        });

        return response()->json([
            'status' => true,
            'learning_path' => $level . '_' . $style,
            'skills' => $skillsWithStatus,
        ]);
    }
}
