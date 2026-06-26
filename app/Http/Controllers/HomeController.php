<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Game;
use App\Models\Progress;

class HomeController extends Controller
{
    public function index()
    {
        $students = Student::all()->map(function ($s) {
            return [
                'name' => $s->name,
                'score' => $s->total_score,
            ];
        });

        $games = Game::all()->map(function ($g) {
            $total = Progress::where('game_id', $g->id)->count();

            $correct = Progress::where('game_id', $g->id)
                ->where('is_correct', true)
                ->count();

            return [
                'title' => $g->title,
                'accuracy' => $total > 0 ? ($correct / $total) * 100 : 0,
            ];
        });

        return view('yachayplay.home', compact('students', 'games'));
    }
}