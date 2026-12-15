<?php

use App\Http\Controllers\Admin\CommentController as AdminCommentController;
use App\Http\Controllers\Admin\PostController as AdminPostController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;

Route::get('/notes', fn () => response()->file(base_path('../js-app/index.html')));

// публичная часть блога
Route::get('/', [PostController::class, 'index'])->name('home');
Route::get('/posts/{post:slug}', [PostController::class, 'show'])->name('posts.show');
Route::post('/posts/{post:slug}/comments', [CommentController::class, 'store'])->name('posts.comments.store');

// админка
Route::prefix('admin')->name('admin.')->group(function () {
    // корзина постов
    Route::get('posts/trash', [AdminPostController::class, 'trash'])->name('posts.trash');
    Route::post('posts/{id}/restore', [AdminPostController::class, 'restore'])->name('posts.restore');
    Route::delete('posts/{id}/force', [AdminPostController::class, 'forceDelete'])->name('posts.forceDelete');

    // публикация и снятие с публикации
    Route::post('posts/{post}/publish', [AdminPostController::class, 'publish'])->name('posts.publish');
    Route::post('posts/{post}/unpublish', [AdminPostController::class, 'unpublish'])->name('posts.unpublish');

    // CRUD постов
    Route::resource('posts', AdminPostController::class)->except(['show']);

    // модерация комментариев
    Route::get('comments', [AdminCommentController::class, 'index'])->name('comments.index');
    Route::post('comments/{comment}/approve', [AdminCommentController::class, 'approve'])->name('comments.approve');
    Route::post('comments/{comment}/reject', [AdminCommentController::class, 'reject'])->name('comments.reject');
    Route::delete('comments/{comment}', [AdminCommentController::class, 'destroy'])->name('comments.destroy');
});
