<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\DirectorMessage;
use App\Models\Leader;
use Illuminate\Support\Facades\Validator;

class DirectorMessageController extends Controller
{
     public function edit()
    {
        // Get leader who is Director
        $director = Leader::where('position', 'General Director & Founder')
                          ->first();

        $message = DirectorMessage::where('leader_id', optional($director)->id)
                                  ->first();

        return view('admin.who_we_are.director-message.edit',
            compact('director', 'message'));
    }


public function update(Request $request)
{
    $validator = Validator::make($request->all(), [
        'leader_id' => 'required|exists:leaders,id',
        'title' => 'required|string|min:3|max:255',
        'message' => 'required|string|min:10',
    ]);

    if ($validator->fails()) {
        return response()->json([
            'success' => false,
            'errors' => $validator->errors()
        ], 422);
    }

    DirectorMessage::updateOrCreate(
        ['leader_id' => $request->leader_id],
        [
            'title' => $request->title,
            'message' => $request->message,
        ]
    );

    return response()->json([
        'success' => true,
        'message' => 'Director message updated successfully'
    ]);
}
}
