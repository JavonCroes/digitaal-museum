<?php

namespace App\Http\Controllers;

use App\Models\Exposition;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function index()
    {
        $expositions = Exposition::orderBy('created_at', 'desc')->get();
        return view('admin.dashboard', compact('expositions'));
    }

    public function create()
    {
        return view('admin.create');
    }

    public function store(Request $request)
    {
        $data = $this->validateExposition($request);
        Exposition::create($data);
        return redirect()->route('admin.expositions.index');
    }

    public function edit(Exposition $exposition)
    {
        return view('admin.edit', compact('exposition'));
    }

    public function update(Request $request, Exposition $exposition)
    {
        $data = $this->validateExposition($request);
        $exposition->update($data);
        return redirect()->route('admin.expositions.index');
    }

    public function destroy(Exposition $exposition)
    {
        $exposition->delete();
        return redirect()->route('admin.expositions.index');
    }

    private function validateExposition(Request $request): array
    {
        $categories = ['geschiedenis', 'figuren', 'gevechten'];

        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:'.implode(',', $categories)],
            'description' => ['nullable', 'string'],
            'image' => ['nullable', 'string', 'max:255'],
            'year' => ['nullable', 'string', 'max:255'],
        ]);
    }
}

