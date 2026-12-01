<?php

namespace App\Http\Controllers\Admin;

use App\Events\CommentModerated;
use App\Http\Controllers\Controller;
use App\Models\Comment;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    // список комментариев для модерации
    public function index(Request $request)
    {
        $status = $request->input('status');
        $query = Comment::with('post')->latest();

        if ($status && array_key_exists($status, Comment::statusOptions())) {
            $query->where('status', $status);
        }

        $comments = $query->paginate(15)->withQueryString();
        $statuses = Comment::statusOptions();

        return view('admin.comments.index', compact('comments', 'statuses', 'status'));
    }

    // одобрить комментарий
    public function approve(Comment $comment)
    {
        $comment->update(['status' => Comment::STATUS_APPROVED]);
        CommentModerated::dispatch($comment);

        return back()->with('success', 'Комментарий одобрен.');
    }

    // отклонить комментарий
    public function reject(Comment $comment)
    {
        $comment->update(['status' => Comment::STATUS_REJECTED]);
        CommentModerated::dispatch($comment);

        return back()->with('success', 'Комментарий отклонен.');
    }

    // удалить комментарий
    public function destroy(Comment $comment)
    {
        $comment->delete();

        return back()->with('success', 'Комментарий удален.');
    }
}
