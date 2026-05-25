<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class SkillObjective extends Model
{
    protected $fillable = [

        'skill_id',

        'title',

        'content_text',

        'visual_content',

        'audio_text',

        'practical_example',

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

    /*
    |--------------------------------------------------------------------------
    | Goal AI Tasks
    |--------------------------------------------------------------------------
    */

    public function aiTasks()
    {
        return $this->hasMany(
            GoalAiTask::class,
            'objective_id'
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Activities
    |--------------------------------------------------------------------------
    */

    public function activities()
    {
        return $this->hasMany(
            SkillActivity::class,
            'objective_id'
        );
    }
}