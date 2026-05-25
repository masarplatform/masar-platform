<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

use App\Models\Certificate;

class CertificateSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        /*
        |--------------------------------------------------------------------------
        | تنظيف البيانات القديمة
        |--------------------------------------------------------------------------
        */

        Certificate::truncate();

        /*
        |--------------------------------------------------------------------------
        | إنشاء الشهادة
        |--------------------------------------------------------------------------
        */

        Certificate::create([

            'user_id' => 2,

            'final_result_id' => 1,

            'certificate_code' =>
                'MASAR-2026-0001',

            'certificate_title' =>
                'شهادة إتمام المسار التكيفي',

            'level' =>
                'advanced',

            'learning_style' =>
                'blended',

            'final_score' => 88,

            'issued_at' => now()
        ]);
    }
}