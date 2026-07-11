<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\Certificate;

class CertificateController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Certificate Page
    |--------------------------------------------------------------------------
    */

    public function show()
    {
        $certificate = Certificate::with(['user','finalResult'])
            ->where('user_id', auth()->id())
            ->latest()->first();

        if (!$certificate) {

            return response()->json([

                'status' => false,

                'message' => 'Certificate not found'

            ], 404);
        }

        return response()->json([

            'status' => true,

            'certificate' => $certificate
        ]);
    }
}