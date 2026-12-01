@extends('layouts.app')

@section('title', 'Управление постами')

@section('content')
    <div class="page-header">
        <h1>Управление постами</h1>
        <div>
            <a href="{{ route('admin.posts.trash') }}" class="btn btn-secondary">Корзина ({{ $trashCount }})</a>
            <a href="{{ route('admin.posts.create') }}" class="btn">Добавить пост</a>
        </div>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Статус</th>
                    <th>Дата</th>
                    <th>Коммент.</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($posts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>
                            <strong>{{ $post->title }}</strong><br>
                            <small>{{ $post->slug }}</small>
                        </td>
                        <td>
                            @if($post->status === \App\Models\Post::STATUS_PUBLISHED)
                                <span class="badge badge-status">{{ $post->status_label }}</span>
                            @elseif($post->status === \App\Models\Post::STATUS_PENDING)
                                <span class="badge badge-pending">{{ $post->status_label }}</span>
                            @elseif($post->status === \App\Models\Post::STATUS_UNPUBLISHED)
                                <span class="badge badge-unpublished">{{ $post->status_label }}</span>
                            @else
                                <span class="badge badge-draft">{{ $post->status_label }}</span>
                            @endif
                        </td>
                        <td class="nowrap">
                            @if($post->status === \App\Models\Post::STATUS_PUBLISHED && $post->published_at)
                                Опубл.: {{ $post->published_at->format('d.m.Y H:i') }}
                            @elseif($post->status === \App\Models\Post::STATUS_PENDING && $post->scheduled_at)
                                План: {{ $post->scheduled_at->format('d.m.Y H:i') }}
                            @else
                                Создан: {{ $post->created_at->format('d.m.Y H:i') }}
                            @endif
                        </td>
                        <td>{{ $post->comments_count }}</td>
                        <td class="nowrap">
                            <a href="{{ route('admin.posts.edit', $post) }}" class="btn btn-sm">Изм.</a>

                            @if($post->isPublished())
                                <form action="{{ route('admin.posts.unpublish', $post) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-secondary">Снять</button>
                                </form>
                            @else
                                <form action="{{ route('admin.posts.publish', $post) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm">Опубликовать</button>
                                </form>
                            @endif

                            <form action="{{ route('admin.posts.destroy', $post) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить пост в корзину?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Постов пока нет.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $posts->links() }}
    </div>
@endsection
