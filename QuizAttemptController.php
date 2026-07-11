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
    public function submit(Request $request)
    {
        $score = 0;
        $percentage = 0;
        $result = 'unknown';

        $userId = $request->user()->id;

        $quiz = Quiz::find($request->quiz_id);

        if (!$quiz) {
            return response()->json([
                'status' => false,
                'message' => 'Quiz not found'
            ], 404);
        }

        // Calculate score
        foreach ($request->answers as $answer) {
            $selectedAnswer = QuizAnswer::find($answer['answer_id']);
            if ($selectedAnswer && $selectedAnswer->is_correct) {
                $score++;
            }
        }

        $totalQuestions = count($request->answers);
        $percentage = $totalQuestions > 0 ? ($score / $totalQuestions) * 100 : 0;

        // Placement
        if ($quiz->type === 'placement') {
            $result = 'beginner';
            if ($percentage >= 75) $result = 'advanced';
            elseif ($percentage >= 50) $result = 'intermediate';
        }

        // VARK
        elseif ($quiz->type === 'vark') {
            $styles = ['visual' => 0, 'auditory' => 0, 'blended' => 0];
            foreach ($request->answers as $answer) {
                $selectedAnswer = QuizAnswer::find($answer['answer_id']);
                if ($selectedAnswer && $selectedAnswer->vark_type) {
                    $type = $selectedAnswer->vark_type;
                    if (in_array($type, ['R', 'K', 'read', 'kinesthetic'])) {
                        $styles['blended']++;
                    } elseif (in_array($type, ['V', 'visual'])) {
                        $styles['visual']++;
                    } elseif (in_array($type, ['A', 'auditory'])) {
                        $styles['auditory']++;
                    } else {
                        $styles[$type] = ($styles[$type] ?? 0) + 1;
                    }
                }
            }
            $result = array_search(max($styles), $styles) ?: 'blended';
        }

        // Post Test
        elseif ($quiz->type === 'post_test') {
            $result = $percentage >= 60 ? 'passed' : 'failed';
        }

        // Skill Quiz
        elseif ($quiz->type === 'skill_quiz') {
            $result = $percentage >= 70 ? 'passed' : 'failed';

            StudentProgress::updateOrCreate(
                ['user_id' => $userId, 'skill_id' => $quiz->skill_id],
                [
                    'progress_percentage' => $percentage,
                    'status' => $percentage >= 70 ? 'completed' : 'in_progress',
                    'quiz_score' => $percentage,
                    'is_completed' => $percentage >= 70,
                    'completed_at' => $percentage >= 70 ? now() : null,
                ]
            );
        }

        // Save attempt
        $attempt = QuizAttempt::create([
            'user_id' => $userId,
            'quiz_id' => $quiz->id,
            'score' => $score,
            'result' => $result,
        ]);

        // Create learning profile if both placement + vark done
        $placementAttempt = QuizAttempt::where('user_id', $userId)
            ->whereHas('quiz', fn($q) => $q->where('type', 'placement'))
            ->latest()->first();

        $varkAttempt = QuizAttempt::where('user_id', $userId)
            ->whereHas('quiz', fn($q) => $q->where('type', 'vark'))
            ->latest()->first();

        if ($placementAttempt && $varkAttempt) {
            UserLearningProfile::updateOrCreate(
                ['user_id' => $userId],
                [
                    'level' => $placementAttempt->result,
                    'learning_style' => $varkAttempt->result,
                    'learning_path' => $placementAttempt->result . '_' . $varkAttempt->result,
                    'current_stage' => 'start',
                ]
            );
        }

        return response()->json([
            'status' => true,
            'score' => $score,
            'percentage' => $percentage,
            'result' => $result,
            'attempt' => $attempt,
        ]);
    }
}
