<?php

namespace App\Http\Controllers;

use App\Events\CommentSubmitted;
use App\Models\Comment;
use App\Models\Post;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // отправка комментария только к опубликованному посту
    public function store(Request $request, Post $post)
    {
        if (! $post->isPublished()) {
            abort(404);
        }

        $validated = $request->validate([
            'author_name' => 'required|string|min:2|max:80',
            'content' => 'required|string|min:3|max:1000',
        ], [
            'author_name.required' => 'Укажите ваше имя.',
            'content.required' => 'Напишите текст комментария.',
        ]);

        $comment = $post->comments()->create([
            'author_name' => $validated['author_name'],
            'content' => $validated['content'],
            'status' => Comment::STATUS_PENDING,
        ]);

        CommentSubmitted::dispatch($comment);

        return redirect()->route('posts.show', $post)
            ->with('success', 'Комментарий отправлен на модерацию.');
    }
}
