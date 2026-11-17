@extends('layouts.app')

@section('title', 'Таблица отзывов')

@section('content')
    <div class="page-header">
        <h1>Сохранённые сообщения (JSON)</h1>
        <a href="{{ route('feedback.create') }}" class="btn">Добавить отзыв</a>
    </div>

    @if (empty($feedbacks))
        <p>Сообщений пока нет.</p>
    @else
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Тема</th>
                        <th>Сообщение</th>
                        <th>Дата</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($feedbacks as $item)
                        <tr>
                            <td>{{ $item['name'] }}</td>
                            <td>{{ $item['email'] }}</td>
                            <td>{{ $item['topic'] }}</td>
                            <td>{{ $item['message'] }}</td>
                            <td class="nowrap">{{ $item['created_at'] }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
@endsection
