<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PageController;
use App\Http\Controllers\FeedbackController;

/*
|--------------------------------------------------------------------------
| Маршруты веб-приложения (Web Routes)
|--------------------------------------------------------------------------
*/

// 1. Главная страница (GET)
Route::get('/', [PageController::class, 'home'])->name('home');

// 2. Страница «О проекте» (GET)
Route::get('/about', [PageController::class, 'about'])->name('about');

// 3. Страница с формой обратной связи (GET)
Route::get('/feedback', [FeedbackController::class, 'create'])->name('feedback.create');

// 4. Обработчик отправки формы (POST)
Route::post('/feedback', [FeedbackController::class, 'store'])->name('feedback.store');

// 5. Страница с выводом всех данных из JSON в виде таблицы (GET)
Route::get('/feedback/list', [FeedbackController::class, 'index'])->name('feedback.index');
