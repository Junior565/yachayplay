<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Progress;

class SyncProgressController extends Controller
{
    public function sync(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'game_id' => 'required|exists:games,id',
            'question_id' => 'required|exists:questions,id',
            'selected_option' => 'required|in:a,b,c,d',
            'is_correct' => 'required|boolean',
            'score' => 'required|integer',
            'time_spent' => 'required|integer',
            'created_at' => 'nullable|date'
        ]);

        if (isset($validated['created_at'])) {
            $validated['created_at'] = $validated['created_at'];
        }

        $progress = Progress::create($validated);

        return response()->json([
            'success' => true,
            'progress_id' => $progress->id,
            'synced_at' => now()
        ]);
    }
}
