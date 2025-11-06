<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Exposition;
use App\Models\QuizQuestion;
use App\Models\QuizScore;

class QuizController extends Controller
{
    public function start(Request $request, $key)
    {
        $exposition = Exposition::where('slug', $key)
            ->orWhere('id', $key)
            ->firstOrFail();

        $requested = (int) $request->input('count', 10);
        $count     = max(5, min(10, $requested));

        $questions = QuizQuestion::where('exposition_id', $exposition->id)
            ->inRandomOrder()
            ->take($count)
            ->get();

        if ($questions->count() < 5) {
            return response()->view('quiz.partials.error', [
                'message' => 'Er zijn nog niet genoeg vragen voor deze expositie. Probeer het later opnieuw.',
            ]);
        }

        $sessionKey = "quiz.{$exposition->id}";
        session([
            $sessionKey => [
                'question_ids' => $questions->pluck('id')->all(),
                'started_at'   => now()->toISOString(),
                'total'        => $questions->count(),
            ],
        ]);

        return response()->view('quiz.partials.form', [
            'exposition' => $exposition,
            'questions'  => $questions,
        ]);
    }

    public function submit(Request $request, $key)
    {
        $exposition = Exposition::where('slug', $key)
            ->orWhere('id', $key)
            ->firstOrFail();

        $sessionKey = "quiz.{$exposition->id}";
        $state      = session($sessionKey);

        if (!$state || empty($state['question_ids'])) {
            return response()->view('quiz.partials.error', [
                'message' => 'Quiz-sessie verlopen. Start de quiz opnieuw.',
            ]);
        }

        $answers = (array) $request->input('answers', []);
        $ids     = (array) $state['question_ids'];

        $pool = QuizQuestion::whereIn('id', $ids)->get()->keyBy('id');

        $score   = 0;
        $total   = count($ids);
        $details = [];

        foreach ($ids as $qid) {
            $q = $pool[$qid] ?? null;
            if (!$q) {
                continue;
            }

            $chosen  = $answers[$qid] ?? null;
            $correct = strtoupper((string) $q->correct_option);
            $ok      = $chosen && strtoupper((string) $chosen) === $correct;

            if ($ok) {
                $score++;
            }

            $details[] = [
                'question' => $q->question,
                'option_a' => $q->option_a,
                'option_b' => $q->option_b,
                'option_c' => $q->option_c,
                'option_d' => $q->option_d,
                'correct'  => $q->correct_option,
                'chosen'   => $chosen,
                'ok'       => $ok,
            ];
        }

        $userName = trim((string) $request->input('user_name', 'Gast')) ?: 'Gast';

        $payload = [
            'exposition_id' => $exposition->id,
            'user_name'     => $userName,
            'score'         => $score,
        ];

        if (Schema::hasColumn('quiz_scores', 'total_questions')) {
            $payload['total_questions'] = $total;
        }

        QuizScore::create($payload);

        session()->forget($sessionKey);

        return response()->view('quiz.partials.result', [
            'exposition' => $exposition,
            'score'      => $score,
            'total'      => $total,
            'details'    => $details,
            'user_name'  => $userName,
        ]);
    }
}
