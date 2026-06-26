<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\PedagogicalAiService;

class AiQuestionController extends Controller
{
    protected PedagogicalAiService $aiService;

    public function __construct(PedagogicalAiService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function generate(Request $request)
    {
        $type = $request->input('type', 'mathematics');
        $difficulty = $request->input('difficulty', 'medium');

        if ($type === 'mathematics') {
            $question = $this->aiService->generateMathQuestion($difficulty);
        } elseif ($type === 'literacy') {
            $question = $this->aiService->generateLiteracyQuestion($difficulty);
        } else {
            return response()->json(['error' => 'Invalid question type'], 400);
        }

        return response()->json($question);
    }
}
