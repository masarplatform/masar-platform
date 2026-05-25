<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Controllers
|--------------------------------------------------------------------------
*/

use App\Http\Controllers\Api\AuthController;

use App\Http\Controllers\Api\QuizController;

use App\Http\Controllers\Api\QuizAttemptController;

use App\Http\Controllers\Api\SkillController;

use App\Http\Controllers\Api\SkillContentController;

use App\Http\Controllers\Api\SkillActivityController;

use App\Http\Controllers\Api\SkillAiActivityController;

use App\Http\Controllers\Api\SkillQuizController;

use App\Http\Controllers\Api\PostTestController;

use App\Http\Controllers\Api\FinalTaskController;

use App\Http\Controllers\Api\FinalResultController;

use App\Http\Controllers\Api\CertificateController;

use App\Http\Controllers\Api\StudentProgressController;

/*
|--------------------------------------------------------------------------
| Public Routes
|--------------------------------------------------------------------------
*/

Route::post('/register', [

    AuthController::class,

    'register'
]);

Route::post('/login', [

    AuthController::class,

    'login'
]);

/*
|--------------------------------------------------------------------------
| Public APIs
|--------------------------------------------------------------------------
*/

Route::get('/quizzes/{id}', [

    QuizController::class,

    'show'
]);

/*
|--------------------------------------------------------------------------
| Protected Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->group(function () {

    /*
    |--------------------------------------------------------------------------
    | Authentication
    |--------------------------------------------------------------------------
    */

    Route::post('/logout', [

        AuthController::class,

        'logout'
    ]);

    Route::get('/me', [

        AuthController::class,

        'me'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Quiz System
    |--------------------------------------------------------------------------
    */

    Route::post('/quiz-submit', [

        QuizAttemptController::class,

        'submit'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Student Progress
    |--------------------------------------------------------------------------
    */

    Route::get('/student-progress', [

        StudentProgressController::class,

        'index'
    ]);

    /*
    |--------------------------------------------------------------------------
    | Student Learning APIs
    |--------------------------------------------------------------------------
    */

    Route::get('/profile', [

        QuizController::class,

        'profile'
    ]);

    Route::get('/my-skills', [

        SkillController::class,

        'mySkills'
    ]);

    Route::get('/skill-content/{skillId}', [

        SkillContentController::class,

        'show'
    ]);

    Route::get('/skill-activities/{skillId}', [

        SkillActivityController::class,

        'show'
    ]);

    Route::get('/skill-ai-activities/{skillId}', [

        SkillAiActivityController::class,

        'show'
    ]);

    Route::get('/skill-quiz/{skillId}', [

        SkillQuizController::class,

        'show'
    ]);

    Route::get('/post-test', [

        PostTestController::class,

        'show'
    ]);

    Route::get('/final-task', [

        FinalTaskController::class,

        'show'
    ]);

    Route::get('/final-result', [

        FinalResultController::class,

        'show'
    ]);

    Route::get('/certificate', [

        CertificateController::class,

        'show'
    ]);
});