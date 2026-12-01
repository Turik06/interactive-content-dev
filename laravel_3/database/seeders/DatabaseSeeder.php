<?php

namespace Database\Seeders;

use App\Models\Comment;
use App\Models\Post;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $post1 = Post::create([
            'title' => 'Знакомство с Laravel',
            'slug' => 'znakomstvo-s-laravel',
            'description' => 'Краткий обзор структуры проекта, маршрутов и контроллеров.',
            'content' => "Laravel разделяет логику на маршруты, контроллеры, модели и шаблоны Blade.\n\nЭто позволяет держать код аккуратным и понятным даже в небольших проектах.",
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(3),
        ]);

        $post2 = Post::create([
            'title' => 'Работа с миграциями и Eloquent',
            'slug' => 'rabota-s-migraciyami-i-eloquent',
            'description' => 'Как описывать таблицы и связи между моделями без ручного SQL.',
            'content' => "Миграции хранят историю изменений структуры БД.\n\nМодели Eloquent упрощают выборку данных с помощью связей и локальных скоупов.",
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subDays(1),
        ]);

        $post3 = Post::create([
            'title' => 'События и слушатели в приложении',
            'slug' => 'sobytiya-i-slushateli-v-prilozhenii',
            'description' => 'Выносим побочные действия из контроллеров в отдельные слушатели.',
            'content' => "Когда запись меняет статус или появляется комментарий, удобно отправить событие.\n\nСлушатели реагируют на него независимо от основного кода контроллера.",
            'status' => Post::STATUS_PUBLISHED,
            'published_at' => now()->subHours(5),
        ]);

        // пост, готовый к автопубликации командой posts:publish
        Post::create([
            'title' => 'Отложенная публикация (время уже подошло)',
            'slug' => 'otlozhennaya-publikaciya-uzhe-pora',
            'description' => 'Этот пост должен опубликоваться при запуске консольной команды.',
            'content' => 'Запись создана с прошедшим временем scheduled_at для проверки консольной команды.',
            'status' => Post::STATUS_PENDING,
            'scheduled_at' => now()->subMinutes(10),
        ]);

        // пост на будущее
        Post::create([
            'title' => 'Будущая статья по расписанию',
            'slug' => 'budushchaya-statya-po-raspisaniyu',
            'description' => 'Публикация запланирована на завтра.',
            'content' => 'Этот материал пока не должен появляться в публичной ленте.',
            'status' => Post::STATUS_PENDING,
            'scheduled_at' => now()->addDay(),
        ]);

        // черновик
        Post::create([
            'title' => 'Черновик заметки про Blade',
            'slug' => 'chernovik-zametki-pro-blade',
            'description' => 'Набросок будущей статьи.',
            'content' => 'Материал еще не закончен.',
            'status' => Post::STATUS_DRAFT,
        ]);

        // снятый с публикации
        Post::create([
            'title' => 'Устаревшая инструкция',
            'slug' => 'ustarevshaya-instrukciya',
            'description' => 'Статья временно скрыта с сайта.',
            'content' => 'Текст скрыт, пока не обновим информацию.',
            'status' => Post::STATUS_UNPUBLISHED,
        ]);

        // комментарии к опубликованным постам
        $post1->comments()->create([
            'author_name' => 'Алексей',
            'content' => 'Хорошее введение, все по делу.',
            'status' => Comment::STATUS_APPROVED,
        ]);

        $post1->comments()->create([
            'author_name' => 'Ольга',
            'content' => 'Жду продолжения про события!',
            'status' => Comment::STATUS_PENDING,
        ]);

        $post2->comments()->create([
            'author_name' => 'Иван',
            'content' => 'Скоупы реально сокращают код в контроллерах.',
            'status' => Comment::STATUS_APPROVED,
        ]);

        $post2->comments()->create([
            'author_name' => 'Спамер',
            'content' => 'Купите гараж недорого!',
            'status' => Comment::STATUS_REJECTED,
        ]);

        $post3->comments()->create([
            'author_name' => 'Дмитрий',
            'content' => 'Очень полезная схема для разделения логики.',
            'status' => Comment::STATUS_PENDING,
        ]);
    }
}
