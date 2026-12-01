<?php

namespace App\Http\Controllers\Admin;

use App\Events\PostPublished;
use App\Events\PostUnpublished;
use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostController extends Controller
{
    // список всех постов в админке
    public function index()
    {
        $posts = Post::withCount('comments')
            ->latest()
            ->paginate(10);

        $trashCount = Post::onlyTrashed()->count();

        return view('admin.posts.index', compact('posts', 'trashCount'));
    }

    // форма создания поста
    public function create()
    {
        $post = new Post(['status' => Post::STATUS_DRAFT]);
        $statuses = Post::statusOptions();

        return view('admin.posts.create', compact('post', 'statuses'));
    }

    // сохранение нового поста
    public function store(Request $request)
    {
        $validated = $this->validatePost($request);
        $validated['slug'] = $this->makeUniqueSlug($validated['title']);

        if ($validated['status'] !== Post::STATUS_PENDING) {
            $validated['scheduled_at'] = null;
        }

        $post = Post::create($validated);

        if ($post->isPublished()) {
            PostPublished::dispatch($post);
        }

        return redirect()->route('admin.posts.edit', $post)
            ->with('success', 'Пост "' . $post->title . '" создан.');
    }

    // форма редактирования поста
    public function edit(Post $post)
    {
        $statuses = Post::statusOptions();

        return view('admin.posts.edit', compact('post', 'statuses'));
    }

    // обновление поста
    public function update(Request $request, Post $post)
    {
        $validated = $this->validatePost($request);
        $oldStatus = $post->status;

        if ($validated['status'] !== Post::STATUS_PENDING) {
            $validated['scheduled_at'] = null;
        }

        $post->update($validated);

        if ($oldStatus !== Post::STATUS_PUBLISHED && $post->isPublished()) {
            PostPublished::dispatch($post);
        } elseif ($oldStatus === Post::STATUS_PUBLISHED && $post->status === Post::STATUS_UNPUBLISHED) {
            PostUnpublished::dispatch($post);
        }

        return redirect()->route('admin.posts.edit', $post)
            ->with('success', 'Пост "' . $post->title . '" обновлен.');
    }

    // быстрая публикация
    public function publish(Post $post)
    {
        $post->update([
            'status' => Post::STATUS_PUBLISHED,
        ]);

        PostPublished::dispatch($post);

        return back()->with('success', 'Пост "' . $post->title . '" опубликован.');
    }

    // снятие с публикации
    public function unpublish(Post $post)
    {
        $post->update([
            'status' => Post::STATUS_UNPUBLISHED,
        ]);

        PostUnpublished::dispatch($post);

        return back()->with('success', 'Пост "' . $post->title . '" снят с публикации.');
    }

    // мягкое удаление в корзину
    public function destroy(Post $post)
    {
        $title = $post->title;
        $post->delete();

        return redirect()->route('admin.posts.index')
            ->with('success', 'Пост "' . $title . '" перемещен в корзину.');
    }

    // список удаленных постов
    public function trash()
    {
        $trashedPosts = Post::onlyTrashed()
            ->latest('deleted_at')
            ->paginate(10);

        return view('admin.posts.trash', compact('trashedPosts'));
    }

    // восстановление из корзины
    public function restore(int $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $post->restore();

        return redirect()->route('admin.posts.trash')
            ->with('success', 'Пост "' . $post->title . '" восстановлен.');
    }

    // полное удаление
    public function forceDelete(int $id)
    {
        $post = Post::onlyTrashed()->findOrFail($id);
        $title = $post->title;
        $post->forceDelete();

        return redirect()->route('admin.posts.trash')
            ->with('success', 'Пост "' . $title . '" удален навсегда.');
    }

    // общие правила валидации
    private function validatePost(Request $request): array
    {
        return $request->validate([
            'title' => 'required|string|min:3|max:200',
            'description' => 'nullable|string|max:500',
            'content' => 'nullable|string',
            'status' => ['required', Rule::in(array_keys(Post::statusOptions()))],
            'scheduled_at' => 'nullable|required_if:status,' . Post::STATUS_PENDING . '|date',
        ], [
            'title.required' => 'Укажите заголовок статьи.',
            'scheduled_at.required_if' => 'Для отложенной публикации нужно выбрать дату и время.',
        ]);
    }

    // уникальный слаг из заголовка
    private function makeUniqueSlug(string $title): string
    {
        $base = Str::slug($title);
        $slug = $base !== '' ? $base : 'post';

        if (Post::withTrashed()->where('slug', $slug)->exists()) {
            $slug .= '-' . Str::random(5);
        }

        return $slug;
    }
}
