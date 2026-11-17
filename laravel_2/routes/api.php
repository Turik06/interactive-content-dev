<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\GameApiController;
use App\Http\Controllers\Api\DeveloperApiController;
use App\Http\Controllers\Api\GenreApiController;

Route::apiResource('games', GameApiController::class)->names('api.games');
Route::apiResource('developers', DeveloperApiController::class)->names('api.developers');
Route::get('genres', [GenreApiController::class, 'index'])->name('api.genres.index');
Route::get('genres/{genre}', [GenreApiController::class, 'show'])->name('api.genres.show');
