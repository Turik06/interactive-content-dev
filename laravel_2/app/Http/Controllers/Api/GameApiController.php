<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\GameResource;
use App\Models\Game;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class GameApiController extends Controller
{
    // список игр с пагинацией, фильтрацией через Query Scopes
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Game::with(['developer', 'genres', 'comments']);

        if ($request->filled('search')) {
            $query->search($request->input('search'));
        }

        if ($request->filled('genre_id')) {
            $query->byGenre((int) $request->input('genre_id'));
        }

        if ($request->boolean('high_rating')) {
            $query->minRating(4.8);
        }

        if ($request->boolean('published_only', true)) {
            $query->published();
        }

        return GameResource::collection($query->recent()->paginate(10));
    }

    // один элемент со связями
    public function show(Game $game): GameResource
    {
        $game->load(['developer', 'genres', 'comments']);

        return new GameResource($game);
    }

    // создание через API
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'developer_id' => 'required|exists:developers,id',
            'title' => 'required|string|min:2|max:150',
            'description' => 'nullable|string|max:2000',
            'price' => 'required|numeric|min:0',
            'release_year' => 'nullable|integer|min:1970|max:2035',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_published' => 'nullable|boolean',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
        ]);

        $validated['slug'] = Str::slug($validated['title']) . '-' . Str::random(5);
        $validated['is_published'] = $request->boolean('is_published', true);

        $game = Game::create($validated);

        if ($request->has('genres')) {
            $game->genres()->sync($request->input('genres', []));
        }

        $game->load(['developer', 'genres']);

        return (new GameResource($game))
            ->response()
            ->setStatusCode(201);
    }

    // обновление через API
    public function update(Request $request, Game $game): GameResource
    {
        $validated = $request->validate([
            'developer_id' => 'sometimes|required|exists:developers,id',
            'title' => 'sometimes|required|string|min:2|max:150',
            'description' => 'nullable|string|max:2000',
            'price' => 'sometimes|required|numeric|min:0',
            'release_year' => 'nullable|integer|min:1970|max:2035',
            'rating' => 'nullable|numeric|min:0|max:5',
            'is_published' => 'nullable|boolean',
            'genres' => 'nullable|array',
            'genres.*' => 'exists:genres,id',
        ]);

        if ($request->has('is_published')) {
            $validated['is_published'] = $request->boolean('is_published');
        }

        $game->update($validated);

        if ($request->has('genres')) {
            $game->genres()->sync($request->input('genres', []));
        }

        $game->load(['developer', 'genres', 'comments']);

        return new GameResource($game);
    }

    // мягкое удаление через API
    public function destroy(Game $game): JsonResponse
    {
        $game->delete();

        return response()->json([
            'message' => 'Игра успешно перемещена в корзину.',
        ]);
    }
}
