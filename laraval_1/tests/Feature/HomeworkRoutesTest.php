<?php

namespace Tests\Feature;

use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HomeworkRoutesTest extends TestCase
{
    /**
     * Проверка доступности главной страницы (GET /).
     */
    public function test_home_page_is_accessible(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
        $response->assertSee('Добро пожаловать в веб-приложение на Laravel');
    }

    /**
     * Проверка доступности страницы «О проекте» (GET /about).
     */
    public function test_about_page_is_accessible(): void
    {
        $response = $this->get('/about');

        $response->assertStatus(200);
        $response->assertSee('Шабалин');
    }

    /**
     * Проверка доступности страницы формы (GET /feedback).
     */
    public function test_feedback_form_page_is_accessible(): void
    {
        $response = $this->get('/feedback');

        $response->assertStatus(200);
        $response->assertSee('Форма обратной связи');
    }

    /**
     * Проверка серверной валидации: пустая форма не должна сохраняться.
     */
    public function test_feedback_form_validation_fails_on_empty_data(): void
    {
        $response = $this->post('/feedback', []);

        $response->assertStatus(302);
        $response->assertSessionHasErrors(['name', 'email', 'topic', 'message']);
    }

    /**
     * Проверка успешной отправки формы, валидации и сохранения в JSON-файл.
     */
    public function test_feedback_form_saves_data_to_json_file(): void
    {
        Storage::fake('local');

        $payload = [
            'name' => 'Тестовый Студент',
            'email' => 'student@example.com',
            'topic' => 'Отзыв о курсе',
            'message' => 'Отличная лабораторная работа по фреймворку Laravel!',
        ];

        $response = $this->post('/feedback', $payload);

        $response->assertStatus(302);
        $response->assertSessionHas('success');

        // Проверяем, что в хранилище появился json-файл
        $files = Storage::disk('local')->files('feedback');
        $this->assertNotEmpty($files);

        // Проверяем содержимое первого файла
        $content = json_decode(Storage::disk('local')->get($files[0]), true);
        $this->assertEquals('Тестовый Студент', $content['name']);
        $this->assertEquals('student@example.com', $content['email']);
        $this->assertEquals('Отзыв о курсе', $content['topic']);
    }

    /**
     * Проверка страницы отображения всех данных в таблице (GET /feedback/list).
     */
    public function test_feedback_list_page_displays_table(): void
    {
        $response = $this->get('/feedback/list');

        $response->assertStatus(200);
        $response->assertSee('Сохраненные данные');
    }
}
