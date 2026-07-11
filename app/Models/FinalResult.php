<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FinalResult extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'user_id',

        'post_test_score',

        'final_task_score',

        'final_score',

        'status',

        'certificate_eligible',

        'feedback',

        'sections_detail'
    ];
    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'certificate_eligible' => 'boolean'
    ];

    /*
    |--------------------------------------------------------------------------
    | User
    |--------------------------------------------------------------------------
    | النتيجة النهائية تتبع مستخدم
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Certificate
    |--------------------------------------------------------------------------
    | النتيجة قد تمتلك شهادة
    */

    public function certificate()
    {
        return $this->hasOne(
            Certificate::class
        );
    }
}