<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Exposition;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str; // ✅ added
use Faker\Factory as Faker;

class ExpositionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        $expositions = [
            //  Geschiedenis
            [
                'title' => 'Industriële Revolutie',
                'category' => 'geschiedenis',
                'year' => 1760,
                'image' => 'images/industrial-revolution-block.jpg',
                // 'description' => $faker->paragraph(5),   // ❌ column no longer exists
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
            [
                'title' => 'Val van het Romeinse Rijk',
                'category' => 'geschiedenis',
                'year' => 476,
                'image' => 'images/romeinse-rijk-block-2.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
            [
                'title' => 'Ottomaanse Rijk',
                'category' => 'geschiedenis',
                'year' => 1299,
                'image' => 'images/ottoman-empire-block.png',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],

            //  Figuren
            [
                'title' => 'Napoleon Bonaparte',
                'category' => 'figuren',
                'year' => 1769,
                'image' => 'images/napoleon.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
            [
                'title' => 'Winston Churchill',
                'category' => 'figuren',
                'year' => 1874,
                'image' => 'images/churchill.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
            [
                'title' => 'Fatih Sultan Mehmet',
                'category' => 'figuren',
                'year' => 1432,
                'image' => 'images/fatih-sultan-mehmet.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],

            //  Gevechten
            [
                'title' => 'Slag bij Hastings',
                'category' => 'gevechten',
                'year' => 1066,
                'image' => 'images/hastings.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
            [
                'title' => 'Slag bij Agincourt',
                'category' => 'gevechten',
                'year' => 1415,
                'image' => 'images/agincourt.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
            [
                'title' => 'Slag bij Nicopolis',
                'category' => 'gevechten',
                'year' => 1396,
                'image' => 'images/nicopolis.jpg',
                'summary' => $faker->paragraph(3),
                'content' => $faker->paragraph(6),
            ],
        ];

        $order = ['geschiedenis' => 0, 'figuren' => 0, 'gevechten' => 0];

        foreach ($expositions as $expo) {
            $order[$expo['category']]++;
            $expo['order'] = $order[$expo['category']];
            $expo['slug']  = Str::slug($expo['title']);

            Exposition::create($expo);
        }
    }
}
