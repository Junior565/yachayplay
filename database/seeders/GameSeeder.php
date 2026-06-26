<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Game;

class GameSeeder extends Seeder
{
    public function run(): void
    {
        $games = [
            [
                'title' => 'Aventura en Kotosh',
                'type' => 'mathematics',
                'location' => 'Kotosh',
                'description' => 'Resuelve problemas matemáticos mientras exploras el templo de Kotosh.',
                'difficulty' => 'easy',
                'icon' => 'kotosh'
            ],
            [
                'title' => 'Palabras del Huallaga',
                'type' => 'literacy',
                'location' => 'Río Huallaga',
                'description' => 'Aprende palabras en español y quechua junto al río Huallaga.',
                'difficulty' => 'medium',
                'icon' => 'huallaga'
            ],
            [
                'title' => 'Mercado de Números',
                'type' => 'mathematics',
                'location' => 'Mercado Modelo',
                'description' => 'Practica operaciones matemáticas en el mercado de Huánuco.',
                'difficulty' => 'medium',
                'icon' => 'mercado'
            ],
            [
                'title' => 'Camino Andino',
                'type' => 'memory',
                'location' => 'Camino Andino',
                'description' => 'Memoria y atención mientras recorres los caminos ancestrales.',
                'difficulty' => 'easy',
                'icon' => 'camino'
            ]
        ];

        foreach ($games as $game) {
            Game::create($game);
        }
    }
}
