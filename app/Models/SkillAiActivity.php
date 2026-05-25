<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillAiActivity extends Model
{
    protected $fillable = [

        'skill_id',

        'title',

        'ai_prompt',

        'instructions',

        'expected_output',

        'activity_type',

        'sort_order'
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
}