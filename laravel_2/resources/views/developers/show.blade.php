@extends('layouts.app')

@section('title', $developer->name)

@section('content')
    <div class="page-header">
        <h1>{{ $developer->name }}</h1>
        <div>
            <a href="{{ route('developers.edit', $developer) }}" class="btn btn-secondary">Редактировать</a>
            <a href="{{ route('developers.index') }}" class="btn btn-secondary">&larr; Ко всем студиям</a>
        </div>
    </div>

    <table class="details-table">
        <tbody>
            <tr>
                <td>Страна:</td>
                <td>{{ $developer->country ?: '—' }}</td>
            </tr>
            <tr>
                <td>Год основания:</td>
                <td>{{ $developer->founded_year ?: '—' }}</td>
            </tr>
            <tr>
                <td>Описание:</td>
                <td>{{ $developer->description ?: 'Описание отсутствует.' }}</td>
            </tr>
        </tbody>
    </table>

    <h2>Игры студии</h2>

    @if ($developer->games->isEmpty())
        <p>Игр этой студии в каталоге пока нет.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Жанры</th>
                        <th>Год</th>
                        <th>Статус</th>
                        <th>Цена</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($developer->games as $game)
                        <tr>
                            <td><a href="{{ route('games.show', $game) }}"><strong>{{ $game->title }}</strong></a></td>
                            <td>
                                @foreach ($game->genres as $genre)
                                    <span class="badge">{{ $genre->name }}</span>
                                @endforeach
                            </td>
                            <td>{{ $game->release_year ?? '—' }}</td>
                            <td>
                                @if($game->is_published)
                                    <span class="badge badge-status">Опубликована</span>
                                @else
                                    <span class="badge badge-draft">Черновик</span>
                                @endif
                            </td>
                            <td class="nowrap">{{ $game->formatted_price }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif

    <div class="comments-section">
        <h2>Отзывы и комментарии ({{ $developer->comments->count() }})</h2>

        @forelse ($developer->comments as $comment)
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
            <h3>Добавить комментарий о студии</h3>
            <form action="{{ route('developers.comments.store', $developer) }}" method="POST" class="form-box">
                @csrf

                <div class="form-group">
                    <label for="author_name">Ваше имя:</label>
                    <input type="text" id="author_name" name="author_name" required>
                </div>

                <div class="form-group">
                    <label for="content">Текст комментария:</label>
                    <textarea id="content" name="content" rows="3" required></textarea>
                </div>

                <button type="submit" class="btn">Отправить</button>
            </form>
        </div>
    </div>
@endsection
