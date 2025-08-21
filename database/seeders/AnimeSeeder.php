<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Anime;

class AnimeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $animes = [
            [
                'serie' => 'Naruto',
                'anio' => 2002,
                'descripcion' => 'Un joven ninja busca reconocimiento y sueña con convertirse en Hokage.',
                'imagen' => 'https://ejemplo.com/naruto.jpg',
            ],
            [
                'serie' => 'One Piece',
                'anio' => 1999,
                'descripcion' => 'Luffy y su tripulación buscan el tesoro legendario One Piece.',
                'imagen' => 'https://ejemplo.com/onepiece.jpg',
            ],
            [
                'serie' => 'Attack on Titan',
                'anio' => 2013,
                'descripcion' => 'La humanidad lucha por sobrevivir contra titanes gigantes.',
                'imagen' => 'https://ejemplo.com/aot.jpg',
            ],
        ];

        foreach ($animes as $anime) {
            Anime::create($anime);
        }
    }
}
