@extends('layouts.app')

@section('title', $game->title)

@section('content')
    <div class="page-header">
        <h1>{{ $game->title }}</h1>
        <div>
            <a href="{{ route('games.edit', $game) }}" class="btn btn-secondary">Редактировать</a>
            <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('Переместить игру в корзину?');" style="display:inline;">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">В корзину</button>
            </form>
        </div>
    </div>

    <table class="details-table">
        <tbody>
            <tr>
                <td>Студия:</td>
                <td><a href="{{ route('developers.show', $game->developer) }}">{{ $game->developer->name }}</a></td>
            </tr>
            <tr>
                <td>Жанры:</td>
                <td>
                    @foreach ($game->genres as $genre)
                        <span class="badge">{{ $genre->name }}</span>
                    @endforeach
                </td>
            </tr>
            <tr>
                <td>Год выпуска:</td>
                <td>{{ $game->release_year ?? '—' }}</td>
            </tr>
            <tr>
                <td>Цена:</td>
                <td><strong>{{ $game->formatted_price }}</strong></td>
            </tr>
            <tr>
                <td>Статус:</td>
                <td>
                    @if($game->is_published)
                        <span class="badge badge-status">Опубликована</span>
                    @else
                        <span class="badge badge-draft">Черновик</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td>Описание:</td>
                <td>{{ $game->description ?? 'Описание отсутствует.' }}</td>
            </tr>
        </tbody>
    </table>

    <div class="comments-section">
        <h2>Комментарии ({{ $game->comments->count() }})</h2>

        @forelse ($game->comments as $comment)
            <div class="comment-item">
                <div class="comment-meta">
                    <strong>{{ $comment->author_name }}</strong> &bull; {{ $comment->created_at->format('d.m.Y H:i') }}
                </div>
                <div class="comment-text">{{ $comment->content }}</div>
                <div style="margin-top: 4px;">
                    <form action="{{ route('comments.destroy', $comment) }}" method="POST" onsubmit="return confirm('Удалить?');" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" style="background:none;border:none;color:#999;font-size:12px;cursor:pointer;padding:0;">Удалить</button>
                    </form>
                </div>
            </div>
        @empty
            <p>Комментариев пока нет.</p>
        @endforelse

        <div style="margin-top: 18px;">
            <h3>Добавить отзыв</h3>
            <form action="{{ route('games.comments.store', $game) }}" method="POST" class="form-box">
                @csrf

                <div class="form-group">
                    <label for="author_name">Имя:</label>
                    <input type="text" id="author_name" name="author_name" value="{{ old('author_name') }}" required>
                </div>

                <div class="form-group">
                    <label for="content">Сообщение:</label>
                    <textarea id="content" name="content" rows="3" required>{{ old('content') }}</textarea>
                </div>

                <button type="submit" class="btn">Отправить</button>
            </form>
        </div>
    </div>

    <p style="margin-top: 20px;">
        <a href="{{ route('games.index') }}">&larr; Ко всем играм</a>
    </p>
@endsection
