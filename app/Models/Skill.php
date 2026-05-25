<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Skill extends Model
{
    protected $fillable = [

        'title',

        'description',

        'level',

        'learning_style',

        'sort_order'
    ];

    /*
    |--------------------------------------------------------------------------
    | Objectives
    |--------------------------------------------------------------------------
    */

    public function objectives()
    {
        return $this->hasMany(
            SkillObjective::class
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
            SkillActivity::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | AI Activities
    |--------------------------------------------------------------------------
    */

    public function aiActivities()
    {
        return $this->hasMany(
            SkillAiActivity::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Quizzes
    |--------------------------------------------------------------------------
    */

    public function quizzes()
    {
        return $this->hasMany(
            Quiz::class
        );
    }
}