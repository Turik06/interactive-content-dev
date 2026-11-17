<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Developer;
use App\Models\Genre;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class GameController extends Controller
{
    // каталог игр с фильтрацией и пагинацией
    public function index(Request $request)
    {
        $genres = Genre::orderBy('name')->get();
        $developers = Developer::orderBy('name')->get();

        $query = Game::with(['developer', 'genres'])->withCount('comments');

        // фильтр по поисковому запросу через scope
        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        // фильтр по жанру через scope
        if ($request->filled('genre')) {
            $query->byGenre((int) $request->input('genre'));
        }

        // фильтр по разработчику
        if ($request->filled('developer')) {
            $query->where('developer_id', (int) $request->input('developer'));
        }

        // фильтр только опубликованные игры через scope
        if ($request->boolean('published_only', true)) {
            $query->published();
        }

        // фильтр по рейтингу через scope
        if ($request->boolean('high_rating')) {
            $query->minRating(4.8);
        }

        $games = $query->recent()->paginate(9)->withQueryString();
        $trashCount = Game::onlyTrashed()->count();

        return view('games.index', compact('games', 'genres', 'developers', 'trashCount'));
    }

    // страница добавления игры
    public function create()
    {
        $developers = Developer::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();

        return view('games.create', compact('developers', 'genres'));
    }

    // сохранение новой игры
    public function store(Request $request)
    {
        $validated = $request->validate([
            'developer_id' => 'required|exists:developers,id',
            'title' => 'required|string|min:2|max:150',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0|max:99999',
            'release_year' => 'nullable|integer|min:1970|max:2035',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_published' => 'nullable|boolean',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
        ], [
            'developer_id.required' => 'Выберите студию-разработчика.',
            'title.required' => 'Укажите название игры.',
            'price.required' => 'Укажите стоимость (0 для бесплатных игр).',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['is_published'] = $request->boolean('is_published');

        $game = Game::create($validated);

        if ($request->has('genres')) {
            $game->genres()->sync($request->input('genres', []));
        }

        return redirect()->route('games.show', $game)
            ->with('success', 'Игра «' . $game->title . '» успешно добавлена в каталог!');
    }

    // детальная страница игры
    public function show(Game $game)
    {
        $game->load(['developer', 'genres', 'comments' => function ($q) {
            $q->latest();
        }]);

        return view('games.show', compact('game'));
    }

    // страница редактирования игры
    public function edit(Game $game)
    {
        $developers = Developer::orderBy('name')->get();
        $genres = Genre::orderBy('name')->get();
        $selectedGenres = $game->genres->pluck('id')->toArray();

        return view('games.edit', compact('game', 'developers', 'genres', 'selectedGenres'));
    }

    // обновление игры
    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'developer_id' => 'required|exists:developers,id',
            'title' => 'required|string|min:2|max:150',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0|max:99999',
            'release_year' => 'nullable|integer|min:1970|max:2035',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_published' => 'nullable|boolean',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
        ]);

        $validated['is_published'] = $request->boolean('is_published');
        $game->update($validated);

        $game->genres()->sync($request->input('genres', []));

        return redirect()->route('games.show', $game)
            ->with('success', 'Данные об игре успешно обновлены!');
    }

    // мягкое удаление в корзину (Soft Delete)
    public function destroy(Game $game)
    {
        $title = $game->title;
        $game->delete();

        return redirect()->route('games.index')
            ->with('success', 'Игра «' . $title . '» перемещена в корзину.');
    }

    // корзина удалённых игр
    public function trash()
    {
        $trashedGames = Game::onlyTrashed()
            ->with(['developer', 'genres'])
            ->latest('deleted_at')
            ->paginate(10);

        return view('games.trash', compact('trashedGames'));
    }

    // восстановление из корзины
    public function restore(int $id)
    {
        $game = Game::onlyTrashed()->findOrFail($id);
        $game->restore();

        return redirect()->route('games.trash')
            ->with('success', 'Игра «' . $game->title . '» успешно восстановлена!');
    }

    // полное безвозвратное удаление
    public function forceDelete(int $id)
    {
        $game = Game::onlyTrashed()->findOrFail($id);
        $title = $game->title;
        $game->forceDelete();

        return redirect()->route('games.trash')
            ->with('success', 'Игра «' . $title . '» окончательно удалена из базы.');
    }
}
