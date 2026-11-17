<?php

namespace App\Http\Controllers;

use App\Models\Developer;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeveloperController extends Controller
{
    public function index()
    {
        $developers = Developer::withCount('games')->orderBy('name')->paginate(12);

        return view('developers.index', compact('developers'));
    }

    public function create()
    {
        return view('developers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'country' => 'nullable|string|max:100',
            'founded_year' => 'nullable|integer|min:1950|max:2026',
            'description' => 'nullable|string|max:2000',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);

        $developer = Developer::create($validated);

        return redirect()->route('developers.show', $developer)
            ->with('success', 'Студия «' . $developer->name . '» успешно добавлена!');
    }

    public function show(Developer $developer)
    {
        $developer->load(['games.genres', 'comments' => function ($q) {
            $q->latest();
        }]);

        return view('developers.show', compact('developer'));
    }

    public function edit(Developer $developer)
    {
        return view('developers.edit', compact('developer'));
    }

    public function update(Request $request, Developer $developer)
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'country' => 'nullable|string|max:100',
            'founded_year' => 'nullable|integer|min:1950|max:2026',
            'description' => 'nullable|string|max:2000',
        ]);

        $developer->update($validated);

        return redirect()->route('developers.show', $developer)
            ->with('success', 'Информация о студии обновлена!');
    }

    public function destroy(Developer $developer)
    {
        $name = $developer->name;
        $developer->delete();

        return redirect()->route('developers.index')
            ->with('success', 'Студия «' . $name . '» удалена.');
    }
}
