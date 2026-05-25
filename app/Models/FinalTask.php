<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalTask extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'user_id',

        'title',

        'description',

        'instructions',

        'expected_output',

        'submission_file',

        'submission_link',

        'score',

        'status',

        'feedback'
    ];

    /*
    |--------------------------------------------------------------------------
    | User
    |--------------------------------------------------------------------------
    | المهمة النهائية تتبع مستخدم
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }
}