<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FeedbackController extends Controller
{
    public function create()
    {
        return view('feedback.create');
    }

    public function store(Request $request)
    {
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

        $data = [
            'name' => $validated['name'],
            'email' => $validated['email'],
            'topic' => $validated['topic'],
            'message' => $validated['message'],
            'created_at' => now()->format('Y-m-d H:i:s'),
        ];

        // сохраняем в отдельный json
        $disk = Storage::disk('local');
        $folder = 'feedback';

        if (!$disk->exists($folder)) {
            $disk->makeDirectory($folder);
        }

        $filename = $folder . '/feedback_' . now()->format('Ymd_His') . '_' . uniqid() . '.json';
        $jsonContent = json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        $disk->put($filename, $jsonContent);

        return redirect()->route('feedback.create')
            ->with('success', 'Данные успешно сохранены в файл: ' . basename($filename));
    }

    public function index()
    {
        $disk = Storage::disk('local');
        $folder = 'feedback';
        $feedbacks = [];

        if ($disk->exists($folder)) {
            $files = $disk->files($folder);

            foreach ($files as $file) {
                if (pathinfo($file, PATHINFO_EXTENSION) === 'json') {
                    $content = $disk->get($file);
                    $data = json_decode($content, true);

                    if (is_array($data)) {
                        $data['filename'] = basename($file);
                        $feedbacks[] = $data;
                    }
                }
            }
        }

        // свежие записи сверху
        usort($feedbacks, function ($a, $b) {
            return strcmp($b['created_at'] ?? '', $a['created_at'] ?? '');
        });

        return view('feedback.index', compact('feedbacks'));
    }
}
