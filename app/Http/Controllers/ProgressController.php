<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Progress;
use App\Models\Student;
use App\Models\Achievement;

class ProgressController extends Controller
{
    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|exists:students,id',
            'game_id' => 'required|exists:games,id',
            'question_id' => 'required|exists:questions,id',
            'selected_option' => 'required|in:a,b,c,d',
            'is_correct' => 'required|boolean',
            'score' => 'required|integer',
            'time_spent' => 'required|integer'
        ]);

        $progress = Progress::create($validated);

        // Check for achievement unlock
        $student = Student::find($validated['student_id']);
        $totalScore = $student->progress()->sum('score');
        
        if ($totalScore >= 50 && !$student->achievements()->where('title', 'Explorador de Kotosh')->exists()) {
            Achievement::create([
                'student_id' => $student->id,
                'title' => 'Explorador de Kotosh',
                'description' => 'Completaste tu primera aventura',
                'badge_icon' => 'explorador',
                'unlocked_at' => now()
            ]);
        }

        return response()->json(['success' => true, 'progress' => $progress]);
    }
}
