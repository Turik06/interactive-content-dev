@extends('layouts.app')

@section('title', 'Список сохраненных заявок')

@section('content')
    <div class="card">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <div>
                <h1>Сохраненные данные (из JSON файлов)</h1>
                <p>Всего записей: <strong>{{ count($feedbacks) }}</strong></p>
            </div>
            <div>
                <a href="{{ route('feedback.create') }}" class="btn">+ Добавить запись</a>
            </div>
        </div>

        @if(count($feedbacks) > 0)
            <div style="overflow-x: auto;">
                <table>
                    <thead>
                        <tr>
                            <th>№</th>
                            <th>Дата и время</th>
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
                                <td style="white-space: nowrap;">{{ $item['created_at'] ?? '—' }}</td>
                                <td><strong>{{ $item['name'] ?? '—' }}</strong></td>
                                <td><a href="mailto:{{ $item['email'] ?? '' }}">{{ $item['email'] ?? '—' }}</a></td>
                                <td>{{ $item['topic'] ?? '—' }}</td>
                                <td style="max-width: 300px; word-break: break-word;">{{ $item['message'] ?? '—' }}</td>
                                <td><code>{{ $item['filename'] ?? '—' }}</code></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div style="text-align: center; padding: 40px 20px; background-color: #f8fafc; border-radius: 8px; border: 1px dashed #cbd5e1;">
                <p style="font-size: 1.1rem; color: #64748b; margin-bottom: 15px;">
                    📭 В хранилище пока нет сохраненных JSON-файлов с данными.
                </p>
                <a href="{{ route('feedback.create') }}" class="btn">Заполнить первую форму</a>
            </div>
        @endif
    </div>
@endsection
