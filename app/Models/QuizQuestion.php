<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizQuestion extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'quiz_id',

        'question',

        'question_type'
    ];

    /*
    |--------------------------------------------------------------------------
    | Quiz
    |--------------------------------------------------------------------------
    | السؤال يتبع اختبار واحد
    */

    public function quiz()
    {
        return $this->belongsTo(
            Quiz::class,
            'quiz_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Answers
    |--------------------------------------------------------------------------
    | السؤال يحتوي عدة إجابات
    */

    public function answers()
    {
        return $this->hasMany(
            QuizAnswer::class,
            'question_id'
        );
    }
}