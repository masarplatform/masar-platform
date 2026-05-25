<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class QuizAnswer extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'question_id',

        'answer',

        'is_correct',

        'vark_type'
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    | تحويل القيم تلقائيًا
    */

    protected $casts = [

        'is_correct' => 'boolean'
    ];

    /*
    |--------------------------------------------------------------------------
    | Question
    |--------------------------------------------------------------------------
    | الإجابة تتبع سؤال واحد
    */

    public function question()
    {
        return $this->belongsTo(
            QuizQuestion::class,
            'question_id'
        );
    }
}