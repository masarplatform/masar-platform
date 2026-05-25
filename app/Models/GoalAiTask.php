<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GoalAiTask extends Model
{
    protected $fillable = [

        'objective_id',

        'task_title',

        'task_prompt',

        'expected_output',

        'ai_level',

        'ai_style',

        'sort_order'
    ];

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