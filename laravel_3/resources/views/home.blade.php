@extends('layouts.app')

@section('title', 'Лента')

@section('content')
    <h1>Лента блога</h1>

    @forelse($posts as $post)
        <article class="post-card">
            <h2>
                <a href="{{ route('posts.show', $post) }}">{{ $post->title }}</a>
            </h2>
            <div class="post-meta">
                Опубликовано: {{ ($post->published_at ?? $post->created_at)->format('d.m.Y H:i') }}
                | Комментариев: {{ $post->approved_comments_count }}
            </div>
            @if($post->description)
                <p>{{ $post->description }}</p>
            @endif
            <a href="{{ route('posts.show', $post) }}" class="btn btn-sm">Читать</a>
        </article>
    @empty
        <p>Опубликованных постов пока нет.</p>
    @endforelse

    <div class="pagination-wrap">
        {{ $posts->links() }}
    </div>
@endsection
