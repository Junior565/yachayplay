<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Question;
use App\Models\Game;

class QuestionController extends Controller
{
    public function create()
    {
        $games = Game::all();
        return view('yachayplay.teacher.questions.create', compact('games'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'question_es' => 'required|string',
            'question_qu' => 'nullable|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:a,b,c,d',
            'explanation_es' => 'required|string',
            'explanation_qu' => 'nullable|string',
            'points' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        Question::create($validated);

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Pregunta creada exitosamente');
    }

    public function edit(Question $question)
    {
        $games = Game::all();
        return view('yachayplay.teacher.questions.edit', compact('question', 'games'));
    }

    public function update(Request $request, Question $question)
    {
        $validated = $request->validate([
            'game_id' => 'required|exists:games,id',
            'question_es' => 'required|string',
            'question_qu' => 'nullable|string',
            'option_a' => 'required|string',
            'option_b' => 'required|string',
            'option_c' => 'required|string',
            'option_d' => 'required|string',
            'correct_option' => 'required|in:a,b,c,d',
            'explanation_es' => 'required|string',
            'explanation_qu' => 'nullable|string',
            'points' => 'required|integer|min:1',
            'difficulty' => 'required|in:easy,medium,hard',
        ]);

        $question->update($validated);

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Pregunta actualizada exitosamente');
    }

    public function destroy(Question $question)
    {
        $question->delete();

        return redirect()->route('yachayplay.teacher.dashboard')
            ->with('success', 'Pregunta eliminada exitosamente');
    }
}
