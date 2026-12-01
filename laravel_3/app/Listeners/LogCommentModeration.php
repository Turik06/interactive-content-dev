<?php

namespace App\Listeners;

use App\Events\CommentModerated;
use Illuminate\Support\Facades\Log;

class LogCommentModeration
{
    // пишем в лог решение модератора
    public function handle(CommentModerated $event): void
    {
        $comment = $event->comment;

        Log::info('Комментарий прошел модерацию', [
            'comment_id' => $comment->id,
            'post_id' => $comment->post_id,
            'status' => $comment->status,
        ]);
    }
}
