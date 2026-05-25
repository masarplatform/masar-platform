<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;

use App\Models\FinalTask;

class FinalTaskController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Final Task Page
    |--------------------------------------------------------------------------
    */

    public function show()
    {
        $task = FinalTask::latest()->first();

        if (!$task) {

            return response()->json([

                'status' => false,

                'message' => 'Final task not found'

            ], 404);
        }

        return response()->json([

            'status' => true,

            'task' => $task
        ]);
    }
}