<?php

namespace App\Http\Controllers;

use App\Models\Note;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class NoteController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(Note::orderBy('id')->get());
    }

    public function store(Request $request): JsonResponse
    {
        $key = $request->validate(['request_id' => 'required|uuid']);
        $note = Note::updateOrCreate($key, $this->noteData($request));

        return response()->json($note, $note->wasRecentlyCreated ? 201 : 200);
    }

    public function update(Request $request, Note $note): JsonResponse
    {
        $note->update($this->noteData($request));

        return response()->json($note);
    }

    public function destroy(int $id): Response
    {
        Note::whereKey($id)->delete();

        return response()->noContent();
    }

    private function noteData(Request $request): array
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'text' => 'nullable|string',
            'category' => 'required|in:personal,study,work',
            'priority' => 'required|in:normal,high',
            'pinned' => 'required|boolean',
        ]);
        $data['text'] ??= '';

        return $data;
    }
}
