<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Student;

class StudentSeeder extends Seeder
{
    public function run(): void
    {
        $students = [
            [
                'name' => 'Mateo Quispe',
                'grade' => '3° Primaria',
                'community' => 'Kotosh',
                'avatar' => 'mateo',
                'preferred_language' => 'es'
            ],
            [
                'name' => 'Sofia Ramos',
                'grade' => '4° Primaria',
                'community' => 'Huánuco',
                'avatar' => 'sofia',
                'preferred_language' => 'es'
            ],
            [
                'name' => 'Lucas Huaman',
                'grade' => '2° Primaria',
                'community' => 'Amarilis',
                'avatar' => 'lucas',
                'preferred_language' => 'qu'
            ],
            [
                'name' => 'Valentina Rojas',
                'grade' => '5° Primaria',
                'community' => 'Chinchao',
                'avatar' => 'valentina',
                'preferred_language' => 'es'
            ],
            [
                'name' => 'Diego Flores',
                'grade' => '3° Primaria',
                'community' => 'Pillco Marca',
                'avatar' => 'diego',
                'preferred_language' => 'qu'
            ]
        ];

        foreach ($students as $student) {
            Student::create($student);
        }
    }
}
