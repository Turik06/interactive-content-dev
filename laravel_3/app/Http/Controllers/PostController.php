<?php

namespace App\Http\Controllers;

use App\Models\Post;

class PostController extends Controller
{
    // лента опубликованных постов
    public function index()
    {
        $posts = Post::published()
            ->withCount('approvedComments')
            ->recent()
            ->paginate(5);

        return view('home', compact('posts'));
    }

    // страница одного поста по slug
    public function show(Post $post)
    {
        if (! $post->isPublished()) {
            abort(404);
        }

        $post->load('approvedComments');

        return view('posts.show', compact('post'));
    }
}
