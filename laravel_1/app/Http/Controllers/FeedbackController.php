<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeedbackController extends Controller
{
    /**
     * Отображение страницы с формой (GET /feedback).
     */
    public function create()
    {
        return view('feedback.create');
    }

    /**
     * Обработка отправки формы (POST /feedback).
     * Валидация и сохранение данных в уникальный JSON-файл.
     */
    public function store(Request $request)
    {
        // 1. Серверная валидация данных формы с понятными русскими сообщениями
        $validated = $request->validate([
            'name' => 'required|string|min:2|max:50',
            'email' => 'required|email|max:100',
            'topic' => 'required|string|max:100',
            'message' => 'required|string|min:5|max:1000',
        ], [
            'name.required' => 'Поле "Имя" обязательно для заполнения.',
            'name.min' => 'Имя должно содержать не менее 2 символов.',
            'email.required' => 'Поле "Email" обязательно для заполнения.',
            'email.email' => 'Введите корректный адрес электронной почты.',
            'topic.required' => 'Пожалуйста, выберите или укажите тему.',
            'message.required' => 'Поле "Сообщение" обязательно для заполнения.',
            'message.min' => 'Сообщение должно содержать как минимум 5 символов.',
        ]);

        // 2. Подготовка массива данных с добавлением времени создания
        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'topic' => $validated['topic'],
            'message' => $validated['message'],
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];

        // 3. Формирование уникального имени файла
        // Пример: feedback_20261023_091500_653abc123.json
        $filename = 'feedback_' . now()->format('Ymd_His') . '_' . uniqid() . '.json';

        // 4. Сохранение данных в JSON файл в хранилище storage/app/private/feedback/
        $jsonContent = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        Storage::disk('local')->put('feedback/' . $filename, $jsonContent);

        // 5. Перенаправление обратно с сообщением об успехе
        return redirect()->route('feedback.create')
            ->with('success', 'Данные успешно сохранены в файл: ' . $filename);
    }

    /**
     * Вывод всех сохраненных записей из JSON-файлов в виде таблицы (GET /feedback/list).
     */
    public function index()
    {
        // Получаем список всех файлов в папке feedback
        $files = Storage::disk('local')->files('feedback');
        $feedbacks = [];

        foreach ($files as $file) {
            // Читаем только файлы с расширением .json
            if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                $content = Storage::disk('local')->get($file);
                $data = json_decode($content, true);

                if (is_array($data)) {
                    $data['filename'] = basename($file);
                    $feedbacks[] = $data;
                }
            }
        }

        // Сортируем: новые записи отображаются первыми
        usort($feedbacks, function ($a, $b) {
            return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
        });

        return view('feedback.index', compact('feedbacks'));
    }
}
