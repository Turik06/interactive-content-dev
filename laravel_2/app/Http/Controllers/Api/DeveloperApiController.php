<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\DeveloperResource;
use App\Models\Developer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Str;

class DeveloperApiController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $developers = Developer::withCount('games')->orderBy('name')->paginate(15);

        return DeveloperResource::collection($developers);
    }

    public function show(Developer $developer): DeveloperResource
    {
        $developer->load(['games.genres', 'comments']);

        return new DeveloperResource($developer);
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:100',
            'country' => 'nullable|string|max:100',
            'founded_year' => 'nullable|integer|min:1950|max:2026',
            'description' => 'nullable|string|max:2000',
        ]);

        $validated['slug'] = Str::slug($validated['name']) . '-' . Str::random(4);

        $developer = Developer::create($validated);

        return (new DeveloperResource($developer))
            ->response()
            ->setStatusCode(201);
    }

    public function update(Request $request, Developer $developer): DeveloperResource
    {
        $validated = $request->validate([
            'name' => 'sometimes|required|string|min:2|max:100',
            'country' => 'nullable|string|max:100',
            'founded_year' => 'nullable|integer|min:1950|max:2026',
            'description' => 'nullable|string|max:2000',
        ]);

        $developer->update($validated);

        return new DeveloperResource($developer);
    }

    public function destroy(Developer $developer): JsonResponse
    {
        $developer->delete();

        return response()->json([
            'message' => 'Студия удалена.',
        ]);
    }
}
