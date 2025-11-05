<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Exposition;
use Faker\Factory as Faker;

class QuizQuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = Faker::create();

        // wipe old if you want a clean slate
        // DB::table('quiz_questions')->truncate();

        foreach (Exposition::all() as $expo) {
            // seed 6 questions per exposition if it has none yet
            $already = DB::table('quiz_questions')
                ->where('exposition_id', $expo->id)
                ->count();

            if ($already >= 6) {
                continue;
            }

            foreach (range(1, 6) as $i) {
                $a = $faker->word();
                $b = $faker->word();
                $c = $faker->word();
                $d = $faker->word();

                DB::table('quiz_questions')->insert([
                    'exposition_id' => $expo->id,
                    'question'      => $faker->sentence(8) . '?',
                    'option_a'      => $a,
                    'option_b'      => $b,
                    'option_c'      => $c,
                    'option_d'      => $d,
                    'correct_option'=> $faker->randomElement(['A','B','C','D']),
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ]);
            }
        }
    }
}
