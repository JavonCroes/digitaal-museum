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
            ->orderBy('order')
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

    public function show($key)
    {
        $exposition = Exposition::where('slug', $key)
            ->orWhere('id', $key)
            ->firstOrFail();

        $cat = $exposition->category;

        $next = Exposition::where('category', $cat)
            ->where('order', '>', $exposition->order)
            ->orderBy('order', 'asc')
            ->first();


        $prev = Exposition::where('category', $cat)
            ->where('order', '<', $exposition->order)
            ->orderBy('order', 'desc')
            ->first();

        if (!$next) {
            $next = Exposition::where('category', $cat)->orderBy('order', 'asc')->first();
        }
        if (!$prev) {
            $prev = Exposition::where('category', $cat)->orderBy('order', 'desc')->first();
        }

        return view('expositions.show', compact('exposition', 'prev', 'next'));
    }


}
