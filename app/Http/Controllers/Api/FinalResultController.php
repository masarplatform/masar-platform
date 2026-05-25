<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\FinalResult;

class FinalResultController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Final Result Page
    |--------------------------------------------------------------------------
    */

    public function show()
    {
        $result = FinalResult::with([

            'user',

            'certificate'

        ])->latest()->first();

        if (!$result) {

            return response()->json([

                'status' => false,

                'message' => 'Final result not found'

            ], 404);
        }

        return response()->json([

            'status' => true,

            'result' => $result
        ]);
    }
}