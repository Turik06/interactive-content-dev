<?php

namespace App\Listeners;

use App\Events\CommentSubmitted;
use Illuminate\Support\Facades\Log;

class NotifyModeratorOnComment
{
    // уведомляем о новом комментарии на модерации
    public function handle(CommentSubmitted $event): void
    {
        $comment = $event->comment;

        Log::info('Новый комментарий ожидает модерации', [
            'comment_id' => $comment->id,
            'post_id' => $comment->post_id,
            'author' => $comment->author_name,
        ]);
    }
}
