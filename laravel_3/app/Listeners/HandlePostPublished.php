<?php

namespace App\Listeners;

use App\Events\PostPublished;
use Illuminate\Support\Facades\Log;

class HandlePostPublished
{
    // фиксируем время публикации и пишем в лог
    public function handle(PostPublished $event): void
    {
        $post = $event->post;

        if ($post->published_at === null || $post->scheduled_at !== null) {
            $post->forceFill([
                'published_at' => $post->published_at ?? now(),
                'scheduled_at' => null,
            ])->saveQuietly();
        }

        Log::info('Пост опубликован', [
            'post_id' => $post->id,
            'slug' => $post->slug,
            'scheduled' => $event->scheduled,
        ]);
    }
}
