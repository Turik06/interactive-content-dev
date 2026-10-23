@extends('layouts.app')

@section('title', 'Таблица данных')

@section('content')
    <h1>Таблица сохраненных данных</h1>
    <p>Всего записей: {{ count($feedbacks) }}</p>
    <p><a href="{{ route('feedback.create') }}">Добавить новую запись</a></p>

    @if(count($feedbacks) > 0)
        <table>
            <thead>
                <tr>
                    <th>№</th>
                    <th>Дата</th>
                    <th>Имя</th>
                    <th>Email</th>
                    <th>Тема</th>
                    <th>Сообщение</th>
                    <th>Имя файла JSON</th>
                </tr>
            </thead>
            <tbody>
                @foreach($feedbacks as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $item['created_at'] ?? '' }}</td>
                        <td>{{ $item['name'] ?? '' }}</td>
                        <td>{{ $item['email'] ?? '' }}</td>
                        <td>{{ $item['topic'] ?? '' }}</td>
                        <td>{{ $item['message'] ?? '' }}</td>
                        <td>{{ $item['filename'] ?? '' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <p>Записей пока нет. <a href="{{ route('feedback.create') }}">Заполните форму</a>, чтобы добавить первую запись.</p>
    @endif
@endsection
