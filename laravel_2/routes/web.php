<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\DeveloperController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\FeedbackController;

// главная и о проекте
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// корзина для мягкого удаления игр (SoftDeletes)
Route::get('/games/trash', [GameController::class, 'trash'])->name('games.trash');
Route::post('/games/{id}/restore', [GameController::class, 'restore'])->name('games.restore');
Route::delete('/games/{id}/force', [GameController::class, 'forceDelete'])->name('games.forceDelete');

// CRUD игр и разработчиков
Route::resource('games', GameController::class);
Route::resource('developers', DeveloperController::class);

// полиморфные комментарии
Route::post('/games/{game}/comments', [CommentController::class, 'storeGameComment'])->name('games.comments.store');
Route::post('/developers/{developer}/comments', [CommentController::class, 'storeDeveloperComment'])->name('developers.comments.store');
Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');

// форма обратной связи из 1-й лабораторной (сохранение в JSON)
Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');
Route::get('/feedback/list', [FeedbackController::class, 'index'])->name('feedback.index');
