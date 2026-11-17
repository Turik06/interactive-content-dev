@extends('layouts.app')

@section('title', 'Студии-разработчики')

@section('content')
    <div class="page-header">
        <h1>Студии-разработчики</h1>
        <a href="{{ route('developers.create') }}" class="btn">+ Добавить студию</a>
    </div>

    @if ($developers->isEmpty())
        <p>Студий пока нет.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Название студии</th>
                        <th>Страна</th>
                        <th>Год основания</th>
                        <th>Игр в каталоге</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($developers as $dev)
                        <tr>
                            <td><a href="{{ route('developers.show', $dev) }}"><strong>{{ $dev->name }}</strong></a></td>
                            <td>{{ $dev->country ?? '—' }}</td>
                            <td>{{ $dev->founded_year ?? '—' }}</td>
                            <td>{{ $dev->games_count }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div style="margin-top: 15px;">
            {{ $developers->links() }}
        </div>
    @endif
@endsection
