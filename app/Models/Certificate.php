<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certificate extends Model
{
    /*
    |--------------------------------------------------------------------------
    | Mass Assignment
    |--------------------------------------------------------------------------
    */

    protected $fillable = [

        'user_id',

        'final_result_id',

        'certificate_code',

        'certificate_title',

        'level',

        'learning_style',

        'final_score',

        'issued_at'
    ];

    /*
    |--------------------------------------------------------------------------
    | Casts
    |--------------------------------------------------------------------------
    */

    protected $casts = [

        'issued_at' => 'datetime'
    ];

    /*
    |--------------------------------------------------------------------------
    | User
    |--------------------------------------------------------------------------
    | الشهادة تتبع مستخدم
    */

    public function user()
    {
        return $this->belongsTo(
            User::class
        );
    }

    /*
    |--------------------------------------------------------------------------
    | Final Result
    |--------------------------------------------------------------------------
    | الشهادة مرتبطة بنتيجة نهائية
    */

    public function finalResult()
    {
        return $this->belongsTo(
            FinalResult::class
        );
    }
}