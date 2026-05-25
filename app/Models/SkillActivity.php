<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillActivity extends Model
{
    protected $fillable = [

        'skill_id',

        'objective_id',

        'activity_question',

        'activity_type',

        'options',

        'correct_answer',

        'feedback_correct',

        'feedback_wrong',

        'sort_order'
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'options' => 'array'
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
    | Objective
    |--------------------------------------------------------------------------
    */

    public function objective()
    {
        return $this->belongsTo(
            SkillObjective::class,
            'objective_id'
        );
    }
}