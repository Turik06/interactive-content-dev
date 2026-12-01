<?php

namespace App\Listeners;

use App\Events\PostUnpublished;
use Illuminate\Support\Facades\Log;

class HandlePostUnpublished
{
    // пишем в лог снятие поста с публикации
    public function handle(PostUnpublished $event): void
    {
        Log::info('Пост снят с публикации', [
            'post_id' => $event->post->id,
            'slug' => $event->post->slug,
        ]);
    }
}
