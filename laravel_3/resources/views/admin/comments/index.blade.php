@extends('layouts.app')

@section('title', 'Модерация комментариев')

@section('content')
    <div class="page-header">
        <h1>Модерация комментариев</h1>
    </div>

    <form method="GET" action="{{ route('admin.comments.index') }}" class="filter-box">
        <div class="filter-row">
            <div class="filter-item">
                <label for="status">Статус:</label>
                <select id="status" name="status">
                    <option value="">Все</option>
                    @foreach($statuses as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <button type="submit" class="btn btn-sm">Показать</button>
            @if($status)
                <a href="{{ route('admin.comments.index') }}" class="btn btn-sm btn-secondary">Сбросить</a>
            @endif
        </div>
    </form>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Пост</th>
                    <th>Автор</th>
                    <th>Текст</th>
                    <th>Статус</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($comments as $comment)
                    <tr>
                        <td>{{ $comment->id }}</td>
                        <td>
                            @if($comment->post)
                                {{ $comment->post->title }}
                            @else
                                <em>Пост удален</em>
                            @endif
                        </td>
                        <td class="nowrap">
                            <strong>{{ $comment->author_name }}</strong><br>
                            <small>{{ $comment->created_at->format('d.m.Y H:i') }}</small>
                        </td>
                        <td>{{ $comment->content }}</td>
                        <td>
                            @if($comment->status === \App\Models\Comment::STATUS_APPROVED)
                                <span class="badge badge-status">{{ $comment->status_label }}</span>
                            @elseif($comment->status === \App\Models\Comment::STATUS_REJECTED)
                                <span class="badge badge-unpublished">{{ $comment->status_label }}</span>
                            @else
                                <span class="badge badge-draft">{{ $comment->status_label }}</span>
                            @endif
                        </td>
                        <td class="nowrap">
                            @if($comment->status !== \App\Models\Comment::STATUS_APPROVED)
                                <form action="{{ route('admin.comments.approve', $comment) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm">Одобрить</button>
                                </form>
                            @endif

                            @if($comment->status !== \App\Models\Comment::STATUS_REJECTED)
                                <form action="{{ route('admin.comments.reject', $comment) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-secondary">Отклонить</button>
                                </form>
                            @endif

                            <form action="{{ route('admin.comments.destroy', $comment) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить комментарий?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Комментариев не найдено.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $comments->links() }}
    </div>
@endsection
