@extends('layouts.app')

@section('title', $post->title)

@section('content')
    <div class="page-header">
        <h1>{{ $post->title }}</h1>
        <a href="{{ route('home') }}" class="btn btn-secondary">К ленте</a>
    </div>

    <div class="post-meta">
        Опубликовано: {{ ($post->published_at ?? $post->created_at)->format('d.m.Y H:i') }}
    </div>

    @if($post->description)
        <p><strong>{{ $post->description }}</strong></p>
    @endif

    <div style="margin-bottom: 24px;">
        {!! nl2br(e($post->content)) !!}
    </div>

    <section class="comments-section">
        <h2>Комментарии ({{ $post->approvedComments->count() }})</h2>

        @forelse($post->approvedComments as $comment)
            <div class="comment-item">
                <div class="comment-meta">
                    <strong>{{ $comment->author_name }}</strong>
                    | {{ $comment->created_at->format('d.m.Y H:i') }}
                </div>
                <div class="comment-text">{{ $comment->content }}</div>
            </div>
        @empty
            <p>Пока нет одобренных комментариев.</p>
        @endforelse

        <h2>Оставить комментарий</h2>
        <form action="{{ route('posts.comments.store', $post) }}" method="POST" class="form-box">
            @csrf
            <div class="form-group">
                <label for="author_name">Ваше имя</label>
                <input type="text" id="author_name" name="author_name" value="{{ old('author_name') }}" required>
                @error('author_name')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <div class="form-group">
                <label for="content">Комментарий</label>
                <textarea id="content" name="content" rows="4" required>{{ old('content') }}</textarea>
                @error('content')
                    <div class="error-text">{{ $message }}</div>
                @enderror
            </div>

            <button type="submit" class="btn">Отправить на модерацию</button>
        </form>
    </section>
@endsection
