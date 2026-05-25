<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UserLearningProfile extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'user_id',

        'level',

        'learning_style',

        'learning_path',

        'current_stage'
    ];

    /*
    |--------------------------------------------------------------------------
    | User
    |--------------------------------------------------------------------------
    | الملف التعليمي يتبع مستخدم
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}