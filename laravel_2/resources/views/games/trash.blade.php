@extends('layouts.app')

@section('title', 'Корзина игр')

@section('content')
    <div class="page-header">
        <h1>Корзина удалённых игр</h1>
        <a href="{{ route('games.index') }}" class="btn btn-secondary">&larr; Ко всем играм</a>
    </div>

    @if ($trashedGames->isEmpty())
        <p>Корзина пуста. Удалённых игр нет.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Студия</th>
                        <th>Дата удаления</th>
                        <th style="text-align: right;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($trashedGames as $game)
                        <tr>
                            <td><strong>{{ $game->title }}</strong></td>
                            <td>{{ $game->developer->name ?? '—' }}</td>
                            <td class="nowrap">{{ $game->deleted_at->format('d.m.Y H:i') }}</td>
                            <td style="text-align: right;" class="nowrap">
                                <form action="{{ route('games.restore', $game->id) }}" method="POST" style="display:inline;">
                                    @csrf
                                    <button type="submit" class="btn btn-sm">Восстановить</button>
                                </form>
                                <form action="{{ route('games.forceDelete', $game->id) }}" method="POST" onsubmit="return confirm('Удалить игру навсегда? Это действие нельзя отменить.');" style="display:inline; margin-left: 4px;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить навсегда</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px;">
            {{ $trashedGames->links() }}
        </div>
    @endif
@endsection
