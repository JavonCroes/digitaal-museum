<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exposition;
use App\Models\QuizScore;

class ExpositionController extends Controller
{
    // Algemene geschiedenis
    public function showHistory()
    {
        $expositions = Exposition::where('category', 'geschiedenis')
            ->orderBy('order') // netjes op volgorde tonen
            ->get();

        return view('expositions.geschiedenis', compact('expositions'));
    }

    // Historische figuren
    public function showFigures()
    {
        $expositions = Exposition::where('category', 'figuren')
            ->orderBy('order')
            ->get();

        return view('expositions.figuren', compact('expositions'));
    }

    // Gevechten / Slagen
    public function showBattles()
    {
        $expositions = Exposition::where('category', 'gevechten')
            ->orderBy('order')
            ->get();

        return view('expositions.gevechten', compact('expositions'));
    }

    // Individuele expositie (werkt met id OF slug, dus niets breekt)
// Individuele expositie (werkt met id OF slug)
    public function show($key)
    {
        // support zowel /expositie/3 als /expositie/ottomaanse-rijk
        $exposition = Exposition::where('slug', $key)
            ->orWhere('id', $key)
            ->firstOrFail();

        $cat = $exposition->category;

        // volgende binnen dezelfde category o.b.v. 'order'
        $next = Exposition::where('category', $cat)
            ->where('order', '>', $exposition->order)
            ->orderBy('order', 'asc')
            ->first();

        // vorige binnen dezelfde category
        $prev = Exposition::where('category', $cat)
            ->where('order', '<', $exposition->order)
            ->orderBy('order', 'desc')
            ->first();

        // optioneel: circular fallback
        if (!$next) {
            $next = Exposition::where('category', $cat)->orderBy('order', 'asc')->first();
        }
        if (!$prev) {
            $prev = Exposition::where('category', $cat)->orderBy('order', 'desc')->first();
        }

        // === Scores (laatste 5) + simpele stats ===
        $recentScores = QuizScore::where('exposition_id', $exposition->id)
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'attempts' => QuizScore::where('exposition_id', $exposition->id)->count(),
            'best'     => QuizScore::where('exposition_id', $exposition->id)->max('score'),
            'avg'      => round((float) QuizScore::where('exposition_id', $exposition->id)->avg('score'), 1),
        ];

        // geef alles door aan de view
        return view('expositions.show', compact('exposition', 'prev', 'next', 'recentScores', 'stats'));
    }

}
