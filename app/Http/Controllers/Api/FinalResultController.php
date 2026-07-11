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

        ])->where('user_id', auth()->id())->latest()->first();

        if (!$result) {

            return response()->json([

                'status' => false,

                'message' => 'Final result not found'

            ], 404);
        }

        $resultData = $result->toArray();
        $resultData['sections_detail'] = $result->sections_detail
            ? json_decode($result->sections_detail, true)
            : null;

        return response()->json([

            'status' => true,

            'result' => $resultData
        ]);
    }
}