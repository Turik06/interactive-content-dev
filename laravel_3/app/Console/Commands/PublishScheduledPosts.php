<?php

namespace App\Console\Commands;

use App\Events\PostPublished;
use App\Models\Post;
use Illuminate\Console\Command;

class PublishScheduledPosts extends Command
{
    protected $signature = 'posts:publish';

    protected $description = 'Публикует отложенные посты, у которых наступило время публикации';

    public function handle(): int
    {
        $posts = Post::readyToPublish()->get();

        if ($posts->isEmpty()) {
            $this->info('Нет постов, готовых к публикации.');
            return self::SUCCESS;
        }

        foreach ($posts as $post) {
            $post->update([
                'status' => Post::STATUS_PUBLISHED,
            ]);

            PostPublished::dispatch($post, true);

            $this->line('Опубликован пост #' . $post->id . ': ' . $post->title);
        }

        $this->info('Готово. Опубликовано постов: ' . $posts->count());

        return self::SUCCESS;
    }
}
