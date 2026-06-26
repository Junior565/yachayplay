<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\Game;
use App\Models\Progress;
use App\Services\PedagogicalAiService;

class TeacherDashboardController extends Controller
{
    protected PedagogicalAiService $aiService;

    public function __construct(PedagogicalAiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function index()
    {
        $totalStudents = Student::count();
        $totalGames = Game::count();
        $totalProgress = Progress::count();

        $averageScore = $totalProgress > 0
            ? Progress::avg('score')
            : 0;

        $lowPerformanceStudents = Student::with('progress')
            ->get()
            ->filter(function ($student) {
                $avg = $student->progress->avg('score');
                return $avg < 10;
            })
            ->values();

        $recentProgress = Progress::with(['student', 'game'])
            ->latest()
            ->take(10)
            ->get();

        // Prepare chart data
        $studentsChartData = Student::all()->map(function ($s) {
            return [
                'name' => $s->name,
                'score' => $s->total_score
            ];
        });

        $gamesChartData = Game::all()->map(function ($g) {
            $total = Progress::where('game_id', $g->id)->count();
            $correct = Progress::where('game_id', $g->id)->where('is_correct', true)->count();
            $accuracy = $total > 0 ? ($correct / $total) * 100 : 0;
            
            return [
                'title' => $g->title,
                'accuracy' => $accuracy
            ];
        });

        return view('yachayplay.teacher.dashboard', compact(
            'totalStudents',
            'totalGames',
            'totalProgress',
            'averageScore',
            'lowPerformanceStudents',
            'recentProgress',
            'studentsChartData',
            'gamesChartData'
        ));
    }

    public function studentDetail(Student $student)
    {
        $student->load(['progress.game', 'progress.question', 'achievements']);
        
        $analysis = $this->aiService->analyzeProgress($student->id);
        $recommendations = $this->aiService->suggestReinforcement($student->id);
        $feedback = $this->aiService->generateFeedback($student->id);

        return view('yachayplay.teacher.student-detail', compact(
            'student',
            'analysis',
            'recommendations',
            'feedback'
        ));
    }
}
