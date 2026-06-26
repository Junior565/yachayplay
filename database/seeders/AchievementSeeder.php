<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Achievement;
use App\Models\Student;

class AchievementSeeder extends Seeder
{
    public function run(): void
    {
        $student1 = Student::where('name', 'Mateo Quispe')->first();
        $student2 = Student::where('name', 'Sofia Ramos')->first();

        $achievements = [
            [
                'student_id' => $student1->id,
                'title' => 'Explorador de Kotosh',
                'description' => 'Completaste tu primera aventura en Kotosh',
                'badge_icon' => 'explorador',
                'unlocked_at' => now()
            ],
            [
                'student_id' => $student1->id,
                'title' => 'Matemático Andino',
                'description' => 'Resolviste 5 problemas matemáticos',
                'badge_icon' => 'matematico',
                'unlocked_at' => now()
            ],
            [
                'student_id' => $student2->id,
                'title' => 'Hablante Bilingüe',
                'description' => 'Aprendiste palabras en quechua y español',
                'badge_icon' => 'bilingue',
                'unlocked_at' => now()
            ],
            [
                'student_id' => $student2->id,
                'title' => 'Amigo del Río',
                'description' => 'Exploraste el Río Huallaga',
                'badge_icon' => 'rio',
                'unlocked_at' => now()
            ]
        ];

        foreach ($achievements as $achievement) {
            Achievement::create($achievement);
        }
    }
}
