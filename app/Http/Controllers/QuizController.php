<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use App\Models\Exposition;
use App\Models\QuizQuestion;
use App\Models\QuizScore;

class QuizController extends Controller
{
    /**
     * Start the quiz for a given exposition (id or slug).
     * Picks 5–10 random questions and returns the form partial for the modal.
     */
    public function start(Request $request, $key)
    {
        // Resolve exposition by slug OR id
        $exposition = Exposition::where('slug', $key)
            ->orWhere('id', $key)
            ->firstOrFail();

        // Clamp number of questions between 5 and 10 (default 10)
        $requested = (int) $request->input('count', 10);
        $count     = max(5, min(10, $requested));

        // Random pool for this exposition
        $questions = QuizQuestion::where('exposition_id', $exposition->id)
            ->inRandomOrder()
            ->take($count)
            ->get();

        if ($questions->count() < 5) {
            // Not enough questions yet
            return response()->view('quiz.partials.error', [
                'message' => 'Er zijn nog niet genoeg vragen voor deze expositie. Probeer het later opnieuw.',
            ]);
        }

        // Store state server-side (authoritative)
        $sessionKey = "quiz.{$exposition->id}";
        session([
            $sessionKey => [
                'question_ids' => $questions->pluck('id')->all(),
                'started_at'   => now()->toISOString(),
                'total'        => $questions->count(),
            ],
        ]);

        // Return the form partial for the modal body
        return response()->view('quiz.partials.form', [
            'exposition' => $exposition,
            'questions'  => $questions,
        ]);
    }

    /**
     * Submit answers, score the quiz, persist the score, and return the result partial.
     */
    public function submit(Request $request, $key)
    {
        // Resolve exposition by slug OR id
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

        // Answers come as answers[question_id] = A/B/C/D
        $answers = (array) $request->input('answers', []);
        $ids     = (array) $state['question_ids'];

        // Load the exact questions we served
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

        // Optional user name
        $userName = trim((string) $request->input('user_name', 'Gast')) ?: 'Gast';

        // Prepare payload for saving score
        $payload = [
            'exposition_id' => $exposition->id,
            'user_name'     => $userName,
            'score'         => $score,
        ];

        // Save total_questions only if the column exists (works with both schemas)
        if (Schema::hasColumn('quiz_scores', 'total_questions')) {
            $payload['total_questions'] = $total;
        }

        QuizScore::create($payload);

        // Clear session so user can’t resubmit same set
        session()->forget($sessionKey);

        // Return the result partial for the modal body
        return response()->view('quiz.partials.result', [
            'exposition' => $exposition,
            'score'      => $score,
            'total'      => $total,
            'details'    => $details,
            'user_name'  => $userName,
        ]);
    }
}
