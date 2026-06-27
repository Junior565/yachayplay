<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Game;
use App\Models\Question;
use App\Models\Student;

class GameController extends Controller
{
    public function play(Student $student, Game $game)
    {
        $questions = $game->questions()->inRandomOrder()->get();
        return view('yachayplay.play', compact('student', 'game', 'questions'));
    }

    public function result(Student $student, Game $game)
    {
        $student->load(['progress' => function($query) use ($game) {
            $query->where('game_id', $game->id);
        }]);
        
        $correctCount = $student->progress->where('is_correct', true)->count();
        $totalCount = $student->progress->count();
        
        // Calcular puntaje en base 0-20 según porcentaje de correctas
        $totalScore = $totalCount > 0 ? round(($correctCount / $totalCount) * 20, 1) : 0;
        
        return view('yachayplay.result', compact('student', 'game', 'totalScore', 'correctCount', 'totalCount'));
    }

    public function create()
    {
        return view('yachayplay.teacher.games.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:math,literacy,memory',
            'location' => 'required|string|max:255',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        Game::create($validated);

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Juego creado exitosamente');
    }

    public function edit(Game $game)
    {
        return view('yachayplay.teacher.games.edit', compact('game'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'type' => 'required|in:math,literacy,memory',
            'location' => 'required|string|max:255',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $game->update($validated);

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Juego actualizado exitosamente');
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Juego eliminado exitosamente');
    }
}
