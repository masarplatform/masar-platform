<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Quiz extends Model
{
    protected $fillable = [

        'skill_id',

        'title',

        'type',

        'description'
    ];

    /*
    |--------------------------------------------------------------------------
    | Skill
    |--------------------------------------------------------------------------
    */

    public function skill()
    {
        return $this->belongsTo(
            Skill::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Questions
    |--------------------------------------------------------------------------
    */

    public function questions()
    {
        return $this->hasMany(
            QuizQuestion::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Attempts
    |--------------------------------------------------------------------------
    */

    public function attempts()
    {
        return $this->hasMany(
            QuizAttempt::class
        );
    }
}