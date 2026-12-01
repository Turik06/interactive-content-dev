@extends('layouts.app')

@section('title', 'Корзина постов')

@section('content')
    <div class="page-header">
        <h1>Корзина постов</h1>
        <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">Назад к постам</a>
    </div>

    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>ID</th>
                    <th>Заголовок</th>
                    <th>Удален</th>
                    <th>Действия</th>
                </tr>
            </thead>
            <tbody>
                @forelse($trashedPosts as $post)
                    <tr>
                        <td>{{ $post->id }}</td>
                        <td>{{ $post->title }}</td>
                        <td class="nowrap">{{ $post->deleted_at->format('d.m.Y H:i') }}</td>
                        <td class="nowrap">
                            <form action="{{ route('admin.posts.restore', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                <button type="submit" class="btn btn-sm">Восстановить</button>
                            </form>
                            <form action="{{ route('admin.posts.forceDelete', $post->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить навсегда?')">Удалить навсегда</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4">Корзина пуста.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="pagination-wrap">
        {{ $trashedPosts->links() }}
    </div>
@endsection
