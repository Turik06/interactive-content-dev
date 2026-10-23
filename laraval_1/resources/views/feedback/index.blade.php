@extends('layouts.app')

@section('title', 'Таблица данных')

@section('content')
    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px; flex-wrap: wrap; gap: 10px;">
        <div>
            <h1>Таблица сохраненных данных</h1>
            <p style="margin-bottom: 0;">Всего записей: <strong>{{ count($feedbacks) }}</strong></p>
        </div>
        <div>
            <a href="{{ route('feedback.create') }}" class="btn">+ Добавить запись</a>
        </div>
    </div>

    @if(count($feedbacks) > 0)
        <div class="table-wrapper">
            <table>
                <thead>
                    <tr>
                        <th style="width: 40px;">№</th>
                        <th style="width: 150px;">Дата</th>
                        <th>Имя</th>
                        <th>Email</th>
                        <th>Тема</th>
                        <th>Сообщение</th>
                        <th>Файл JSON</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($feedbacks as $index => $item)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td style="white-space: nowrap; font-size: 13px;">{{ $item['created_at'] ?? '—' }}</td>
                            <td><strong>{{ $item['name'] ?? '—' }}</strong></td>
                            <td><a href="mailto:{{ $item['email'] ?? '' }}">{{ $item['email'] ?? '—' }}</a></td>
                            <td>{{ $item['topic'] ?? '—' }}</td>
                            <td style="max-width: 250px; word-break: break-word;">{{ $item['message'] ?? '—' }}</td>
                            <td><code style="font-size: 12px; background: #eef2f5; padding: 2px 5px; border-radius: 3px;">{{ $item['filename'] ?? '—' }}</code></td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div style="background-color: #f8fafc; border: 1px dashed #ced4da; border-radius: 6px; padding: 30px; text-align: center; margin-top: 20px;">
            <p style="color: #6c757d; font-size: 15px; margin-bottom: 15px;">
                Записей в хранилище пока нет.
            </p>
            <a href="{{ route('feedback.create') }}" class="btn">Заполнить первую форму</a>
        </div>
    @endif
@endsection
