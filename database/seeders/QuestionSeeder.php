<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Question;
use App\Models\Game;

class QuestionSeeder extends Seeder
{
    public function run(): void
    {
        $kotoshGame = Game::where('title', 'Aventura en Kotosh')->first();
        $huallagaGame = Game::where('title', 'Palabras del Huallaga')->first();
        $mercadoGame = Game::where('title', 'Mercado de Números')->first();
        $caminoGame = Game::where('title', 'Camino Andino')->first();

        $questions = [
            // Kotosh - Mathematics
            [
                'game_id' => $kotoshGame->id,
                'question_es' => 'Si tienes 3 piedras y encuentras 2 más, ¿cuántas piedras tienes en total?',
                'question_qu' => '3 rumiwan, 2 rurayta taripuy, ¿imaqta rumiychik?',
                'option_a' => '4',
                'option_b' => '5',
                'option_c' => '6',
                'option_d' => '7',
                'correct_option' => 'b',
                'explanation_es' => '3 + 2 = 5',
                'explanation_qu' => '3 + 2 = 5',
                'points' => 10
            ],
            [
                'game_id' => $kotoshGame->id,
                'question_es' => 'El templo de Kotosh tiene 4 esquinas. Si quitas 1 esquina, ¿cuántas quedan?',
                'question_qu' => 'Kotosh wasipi 4 kuchu kachkan. 1 kuchuta qichuy, ¿imaqta kuchu?',
                'option_a' => '2',
                'option_b' => '3',
                'option_c' => '4',
                'option_d' => '5',
                'correct_option' => 'c',
                'explanation_es' => 'Las esquinas son parte de la forma, no se pueden quitar así.',
                'explanation_qu' => 'Kuchukuna formapi, mana qichuyta atinchu.',
                'points' => 15
            ],
            [
                'game_id' => $kotoshGame->id,
                'question_es' => 'Si tienes 7 monedas y gastas 3, ¿cuántas te quedan?',
                'question_qu' => '7 qullqiyuq kachkanki, 3ta apamuspa, ¿imaqta qullqi?',
                'option_a' => '3',
                'option_b' => '4',
                'option_c' => '5',
                'option_d' => '6',
                'correct_option' => 'b',
                'explanation_es' => '7 - 3 = 4',
                'explanation_qu' => '7 - 3 = 4',
                'points' => 10
            ],
            // Huallaga - Literacy
            [
                'game_id' => $huallagaGame->id,
                'question_es' => '¿Qué significa "Yachay" en quechua?',
                'question_qu' => '¿Imatah "Yachay" qhichwapi?',
                'option_a' => 'Agua',
                'option_b' => 'Saber',
                'option_c' => 'Tierra',
                'option_d' => 'Sol',
                'correct_option' => 'b',
                'explanation_es' => 'Yachay significa saber o conocimiento.',
                'explanation_qu' => 'Yachayqa yachayninmi.',
                'points' => 10
            ],
            [
                'game_id' => $huallagaGame->id,
                'question_es' => '¿Cómo se dice "Río" en quechua?',
                'question_qu' => '¿Maytatah "Río" qhichwapi?',
                'option_a' => 'Mayu',
                'option_b' => 'Punku',
                'option_c' => 'Yaku',
                'option_d' => 'Urqu',
                'correct_option' => 'a',
                'explanation_es' => 'Mayu significa río en quechua.',
                'explanation_qu' => 'Mayuqa mayum.',
                'points' => 10
            ],
            [
                'game_id' => $huallagaGame->id,
                'question_es' => 'Completa: El río Huallaga es _____ de agua.',
                'question_qu' => 'Yuyaychay: Huallaga mayuqa _____ yaku.',
                'option_a' => 'poco',
                'option_b' => 'mucho',
                'option_c' => 'seco',
                'option_d' => 'frío',
                'correct_option' => 'b',
                'explanation_es' => 'El río tiene mucha agua.',
                'explanation_qu' => 'Mayuqa ancha yakuyuqmi.',
                'points' => 10
            ],
            // Mercado - Mathematics
            [
                'game_id' => $mercadoGame->id,
                'question_es' => 'En el mercado, 3 manzanas cuestan 6 soles. ¿Cuánto cuesta 1 manzana?',
                'question_qu' => 'Mercadopi, 3 mansanaka 6 sol. 1 mansanaqa imatah?',
                'option_a' => '1 sol',
                'option_b' => '2 soles',
                'option_c' => '3 soles',
                'option_d' => '4 soles',
                'correct_option' => 'b',
                'explanation_es' => '6 ÷ 3 = 2 soles por manzana.',
                'explanation_qu' => '6 ÷ 3 = 2 sol mansanapaq.',
                'points' => 15
            ],
            [
                'game_id' => $mercadoGame->id,
                'question_es' => 'Si compras 2 papas a 1 sol cada una y 1 tomate a 2 soles, ¿cuánto pagas?',
                'question_qu' => '2 papa 1 solpi, 1 tomate 2 solpi, ¿imaqta pagay?',
                'option_a' => '3 soles',
                'option_b' => '4 soles',
                'option_c' => '5 soles',
                'option_d' => '6 soles',
                'correct_option' => 'b',
                'explanation_es' => '2 + 2 = 4 soles.',
                'explanation_qu' => '2 + 2 = 4 sol.',
                'points' => 15
            ],
            [
                'game_id' => $mercadoGame->id,
                'question_es' => 'Tienes 10 soles y gastas 7 en comida. ¿Cuánto te queda?',
                'question_qu' => '10 solniyuq kachkanki, 7ta mikhuyman, ¿imaqta?',
                'option_a' => '2 soles',
                'option_b' => '3 soles',
                'option_c' => '4 soles',
                'option_d' => '5 soles',
                'correct_option' => 'b',
                'explanation_es' => '10 - 7 = 3 soles.',
                'explanation_qu' => '10 - 7 = 3 sol.',
                'points' => 10
            ],
            // Camino Andino - Memory
            [
                'game_id' => $caminoGame->id,
                'question_es' => '¿Qué animal se usa para transportar carga en los Andes?',
                'question_qu' => '¿Ima animal Andespi cargata apaykachan?',
                'option_a' => 'Caballo',
                'option_b' => 'Llama',
                'option_c' => 'Vaca',
                'option_d' => 'Perro',
                'correct_option' => 'b',
                'explanation_es' => 'La llama es el animal tradicional de carga en los Andes.',
                'explanation_qu' => 'Llamaqa Andespi apaykachana animalmi.',
                'points' => 10
            ],
            [
                'game_id' => $caminoGame->id,
                'question_es' => 'El camino Inca conectaba diferentes _____.',
                'question_qu' => 'Inka ñanqa _____ tinkun.',
                'option_a' => 'ríos',
                'option_b' => 'pueblos',
                'option_c' => 'montañas',
                'option_d' => 'mares',
                'correct_option' => 'b',
                'explanation_es' => 'El Qhapaq Ñan conectaba pueblos y ciudades.',
                'explanation_qu' => 'Qhapaq Ñanqa llaqtakunata tinkun.',
                'points' => 10
            ],
            [
                'game_id' => $caminoGame->id,
                'question_es' => '¿Qué planta es sagrada en los Andes?',
                'question_qu' => '¿Ima yuraq Andespi sumaq?',
                'option_a' => 'Rosa',
                'option_b' => 'Coca',
                'option_c' => 'Orquídea',
                'option_d' => 'Clavel',
                'correct_option' => 'b',
                'explanation_es' => 'La hoja de coca es sagrada en la cultura andina.',
                'explanation_qu' => 'Coca pankaqa Andespi sumaqmi.',
                'points' => 10
            ]
        ];

        foreach ($questions as $question) {
            Question::create($question);
        }
    }
}
