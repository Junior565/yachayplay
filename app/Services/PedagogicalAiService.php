<?php

namespace App\Services;

use App\Models\Student;
use App\Models\Progress;

class PedagogicalAiService
{
    protected string $mode;

    public function __construct()
    {
        $this->mode = config('app.ai_mode', 'local');
    }

    public function generateMathQuestion(string $difficulty = 'medium'): array
    {
        if ($this->mode === 'api') {
            return $this->generateFromApi('math', $difficulty);
        }

        return $this->generateLocalMathQuestion($difficulty);
    }

    protected function generateLocalMathQuestion(string $difficulty): array
    {
        $operations = ['+', '-'];
        $operation = $operations[array_rand($operations)];

        if ($difficulty === 'easy') {
            $a = rand(1, 10);
            $b = rand(1, 10);
        } elseif ($difficulty === 'medium') {
            $a = rand(5, 20);
            $b = rand(1, 15);
        } else {
            $a = rand(10, 50);
            $b = rand(5, 30);
        }

        if ($operation === '-' && $a < $b) {
            [$a, $b] = [$b, $a];
        }

        $result = $operation === '+' ? $a + $b : $a - $b;

        $wrongAnswers = [
            $result + rand(1, 5),
            $result - rand(1, 3),
            $result + rand(6, 10)
        ];

        $options = array_merge([$result], $wrongAnswers);
        shuffle($options);

        $correctIndex = array_search($result, $options);
        $correctOption = chr(97 + $correctIndex);

        return [
            'question_es' => "¿Cuánto es {$a} {$operation} {$b}?",
            'question_qu' => $this->translateToQuechua("¿Cuánto es {$a} {$operation} {$b}?"),
            'option_a' => (string)$options[0],
            'option_b' => (string)$options[1],
            'option_c' => (string)$options[2],
            'option_d' => (string)$options[3],
            'correct_option' => $correctOption,
            'explanation_es' => "{$a} {$operation} {$b} = {$result}",
            'explanation_qu' => $this->translateToQuechua("{$a} {$operation} {$b} = {$result}"),
            'points' => $difficulty === 'easy' ? 10 : ($difficulty === 'medium' ? 15 : 20)
        ];
    }

    public function generateLiteracyQuestion(string $difficulty = 'medium'): array
    {
        if ($this->mode === 'api') {
            return $this->generateFromApi('literacy', $difficulty);
        }

        return $this->generateLocalLiteracyQuestion($difficulty);
    }

    protected function generateLocalLiteracyQuestion(string $difficulty): array
    {
        $vocabulary = [
            [
                'es' => 'sol',
                'qu' => 'inti',
                'options' => ['luna', 'estrella', 'nube']
            ],
            [
                'es' => 'agua',
                'qu' => 'yaku',
                'options' => ['tierra', 'fuego', 'aire']
            ],
            [
                'es' => 'casa',
                'qu' => 'wasipi',
                'options' => ['escuela', 'mercado', 'templo']
            ],
            [
                'es' => 'montaña',
                'qu' => 'urqu',
                'options' => ['río', 'valle', 'bosque']
            ],
            [
                'es' => 'flor',
                'qu' => 'tika',
                'options' => ['arbol', 'hoja', 'raiz']
            ]
        ];

        $word = $vocabulary[array_rand($vocabulary)];
        $options = array_merge([$word['qu']], $word['options']);
        shuffle($options);

        $correctIndex = array_search($word['qu'], $options);
        $correctOption = chr(97 + $correctIndex);

        return [
            'question_es' => "¿Cómo se dice \"{$word['es']}\" en quechua?",
            'question_qu' => "¿Maytatah \"{$word['es']}\" qhichwapi?",
            'option_a' => $options[0],
            'option_b' => $options[1],
            'option_c' => $options[2],
            'option_d' => $options[3],
            'correct_option' => $correctOption,
            'explanation_es' => "\"{$word['es']}\" se dice \"{$word['qu']}\" en quechua.",
            'explanation_qu' => "\"{$word['es']}\"qa \"{$word['qu']}\"mi qhichwapi.",
            'points' => $difficulty === 'easy' ? 10 : ($difficulty === 'medium' ? 15 : 20)
        ];
    }

    public function generateFeedback(int $studentId): string
    {
        $student = Student::find($studentId);
        if (!$student) {
            return 'Estudiante no encontrado.';
        }

        $progress = Progress::where('student_id', $studentId)->get();
        $totalQuestions = $progress->count();
        $correctAnswers = $progress->where('is_correct', true)->count();
        $accuracy = $totalQuestions > 0 ? ($correctAnswers / $totalQuestions) * 100 : 0;

        if ($accuracy >= 80) {
            return "¡Excelente trabajo, {$student->name}! Estás demostrando un gran aprendizaje. Sigue así.";
        } elseif ($accuracy >= 60) {
            return "Bien hecho, {$student->name}. Estás progresando, pero puedes mejorar practicando más.";
        } else {
            return "No te rindas, {$student->name}. Con más práctica lograrás mejores resultados.";
        }
    }

    public function suggestReinforcement(int $studentId): array
    {
        $student = Student::find($studentId);
        if (!$student) {
            return ['message' => 'Estudiante no encontrado.'];
        }

        $progress = Progress::where('student_id', $studentId)
            ->with(['game', 'question'])
            ->get();

        $gamePerformance = [];
        foreach ($progress as $p) {
            $gameType = $p->game->type;
            if (!isset($gamePerformance[$gameType])) {
                $gamePerformance[$gameType] = ['correct' => 0, 'total' => 0];
            }
            $gamePerformance[$gameType]['total']++;
            if ($p->is_correct) {
                $gamePerformance[$gameType]['correct']++;
            }
        }

        $recommendations = [];

        foreach ($gamePerformance as $type => $stats) {
            $accuracy = ($stats['correct'] / $stats['total']) * 100;
            if ($accuracy < 60) {
                if ($type === 'mathematics') {
                    $recommendations[] = "El estudiante necesita reforzar operaciones matemáticas básicas (sumas y restas).";
                } elseif ($type === 'literacy') {
                    $recommendations[] = "El estudiante necesita practicar vocabulario en español y quechua.";
                } elseif ($type === 'memory') {
                    $recommendations[] = "El estudiante debe ejercitar la memoria con actividades de repetición.";
                }
            }
        }

        if (empty($recommendations)) {
            $recommendations[] = "El estudiante tiene un buen rendimiento general. Continuar con el nivel actual.";
        }

        return [
            'student_name' => $student->name,
            'recommendations' => $recommendations,
            'performance_by_type' => $gamePerformance
        ];
    }

    public function analyzeProgress(int $studentId): array
    {
        $student = Student::find($studentId);
        if (!$student) {
            return ['error' => 'Estudiante no encontrado.'];
        }

        $progress = Progress::where('student_id', $studentId)
            ->with(['game', 'question'])
            ->get();

        $totalQuestions = $progress->count();
        $correctAnswers = $progress->where('is_correct', true)->count();
        $accuracy = $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 100, 2) : 0;
        
        // Calcular puntaje en base 0-20
        $totalScore = $totalQuestions > 0 ? round(($correctAnswers / $totalQuestions) * 20, 1) : 0;
        $avgTime = $totalQuestions > 0 ? round($progress->avg('time_spent'), 2) : 0;

        $gamesPlayed = $progress->pluck('game_id')->unique()->count();
        $recentActivity = $progress->sortByDesc('created_at')->take(5);

        return [
            'student' => $student->name,
            'total_score' => $totalScore,
            'total_questions' => $totalQuestions,
            'correct_answers' => $correctAnswers,
            'accuracy_percentage' => $accuracy,
            'average_time_seconds' => $avgTime,
            'games_played' => $gamesPlayed,
            'recent_activity' => $recentActivity->map(function ($p) {
                return [
                    'game' => $p->game->title,
                    'is_correct' => $p->is_correct,
                    'score' => $p->score,
                    'date' => $p->created_at->format('Y-m-d H:i')
                ];
            })
        ];
    }

    protected function generateFromApi(string $type, string $difficulty): array
    {
        // Placeholder for future API integration
        // This structure is prepared for when an external AI API is available
        return $this->generateLocalMathQuestion($difficulty);
    }

    protected function translateToQuechua(string $text): string
    {
        // Simplified translation for prototype
        // In production, this would use a proper translation service
        $translations = [
            '¿Cuánto es' => '¿Imaqta',
            '=' => '=',
            '+' => '+',
            '-' => '-'
        ];

        foreach ($translations as $es => $qu) {
            $text = str_replace($es, $qu, $text);
        }

        return $text;
    }
}
