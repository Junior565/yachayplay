<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Progress;
use App\Models\Student;
use App\Models\Game;
use App\Models\Question;

class ProgressSeeder extends Seeder
{
    public function run(): void
    {
        $student1 = Student::where('name', 'Mateo Quispe')->first();
        $student2 = Student::where('name', 'Sofia Ramos')->first();
        $kotoshGame = Game::where('title', 'Aventura en Kotosh')->first();
        $huallagaGame = Game::where('title', 'Palabras del Huallaga')->first();
        
        $kotoshQuestions = Question::where('game_id', $kotoshGame->id)->get();
        $huallagaQuestions = Question::where('game_id', $huallagaGame->id)->get();

        // Mateo's progress in Kotosh
        Progress::create([
            'student_id' => $student1->id,
            'game_id' => $kotoshGame->id,
            'question_id' => $kotoshQuestions[0]->id,
            'selected_option' => 'b',
            'is_correct' => true,
            'score' => 10,
            'time_spent' => 15
        ]);

        Progress::create([
            'student_id' => $student1->id,
            'game_id' => $kotoshGame->id,
            'question_id' => $kotoshQuestions[1]->id,
            'selected_option' => 'a',
            'is_correct' => false,
            'score' => 0,
            'time_spent' => 20
        ]);

        Progress::create([
            'student_id' => $student1->id,
            'game_id' => $kotoshGame->id,
            'question_id' => $kotoshQuestions[2]->id,
            'selected_option' => 'b',
            'is_correct' => true,
            'score' => 10,
            'time_spent' => 12
        ]);

        // Sofia's progress in Huallaga
        Progress::create([
            'student_id' => $student2->id,
            'game_id' => $huallagaGame->id,
            'question_id' => $huallagaQuestions[0]->id,
            'selected_option' => 'b',
            'is_correct' => true,
            'score' => 10,
            'time_spent' => 10
        ]);

        Progress::create([
            'student_id' => $student2->id,
            'game_id' => $huallagaGame->id,
            'question_id' => $huallagaQuestions[1]->id,
            'selected_option' => 'a',
            'is_correct' => true,
            'score' => 10,
            'time_spent' => 8
        ]);

        Progress::create([
            'student_id' => $student2->id,
            'game_id' => $huallagaGame->id,
            'question_id' => $huallagaQuestions[2]->id,
            'selected_option' => 'c',
            'is_correct' => false,
            'score' => 0,
            'time_spent' => 18
        ]);
    }
}
