<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Developer;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // комментарий к игре
    public function storeGameComment(Request $request, Game $game)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|min:2|max:60',
            'content' => 'required|string|min:3|max:1000',
        ], [
            'author_name.required' => 'Укажите ваше имя или никнейм.',
            'content.required' => 'Напишите текст отзыва.',
            'content.min' => 'Отзыв должен быть не короче 3 символов.',
        ]);

        $game->comments()->create($validated);

        return redirect()->route('games.show', $game)
            ->with('success', 'Ваш отзыв успешно опубликован!');
    }

    // комментарий к студии/разработчику
    public function storeDeveloperComment(Request $request, Developer $developer)
    {
        $validated = $request->validate([
            'author_name' => 'required|string|min:2|max:60',
            'content' => 'required|string|min:3|max:1000',
        ]);

        $developer->comments()->create($validated);

        return redirect()->route('developers.show', $developer)
            ->with('success', 'Ваш комментарий к студии добавлен!');
    }

    // удаление комментария
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Комментарий удалён.');
    }
}
