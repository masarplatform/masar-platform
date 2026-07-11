<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\QuizController;
use App\Http\Controllers\Api\QuizAttemptController;
use App\Http\Controllers\Api\SkillController;
use App\Http\Controllers\Api\SkillContentController;
use App\Http\Controllers\Api\SkillActivityController;
use App\Http\Controllers\Api\SkillAiActivityController;
use App\Http\Controllers\Api\SkillQuizController;
use App\Http\Controllers\Api\StudentProgressController;
use App\Http\Controllers\Api\PostTestController;
use App\Http\Controllers\Api\FinalTaskController;
use App\Http\Controllers\Api\FinalTaskSubmitController;
use App\Http\Controllers\Api\FinalResultController;
use App\Http\Controllers\Api\CertificateController;
use App\Http\Controllers\Api\PasswordResetController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login',    [AuthController::class, 'login']);

// Password Reset — public (no auth required)
Route::post('/forgot-password',    [PasswordResetController::class, 'sendResetLink']);
Route::post('/verify-reset-token', [PasswordResetController::class, 'verifyToken']);
Route::post('/reset-password',     [PasswordResetController::class, 'resetPassword']);

// Quizzes
Route::get('/quizzes/{id}', [QuizController::class, 'show']);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me',      [AuthController::class, 'me']);

    // Quiz
    Route::get('/profile',      [QuizController::class, 'profile']);
    Route::post('/quiz-submit', [QuizAttemptController::class, 'submit']);

    // Skills
    Route::get('/my-skills',                    [SkillController::class, 'mySkills']);
    Route::get('/skill-content/{skillId}',      [SkillContentController::class, 'show']);
    Route::get('/skill-activities/{skillId}',   [SkillActivityController::class, 'show']);
    Route::get('/skill-ai-activities/{skillId}',[SkillAiActivityController::class, 'show']);
    Route::get('/skill-quiz/{skillId}',         [SkillQuizController::class, 'show']);

    // Progress
    Route::get('/student-progress', [StudentProgressController::class, 'index']);

    // Post Test
    Route::get('/post-test', [PostTestController::class, 'show']);

    // Final Task
    Route::get('/final-task',        [FinalTaskController::class, 'show']);
    Route::post('/final-task/submit',[FinalTaskSubmitController::class, 'submit']);

    // Results & Certificate
    Route::get('/final-result', [FinalResultController::class, 'show']);
    Route::get('/certificate',  [CertificateController::class, 'show']);
    Route::post('/skill-ai-chat', [App\Http\Controllers\Api\SkillAiChatController::class, 'chat' ]);
});