<?php

use App\Http\Controllers\NoteController;
use Illuminate\Support\Facades\Route;

Route::get('/notes', [NoteController::class, 'index']);
Route::post('/notes', [NoteController::class, 'store']);
Route::patch('/notes/{note}', [NoteController::class, 'update'])->whereNumber('note');
Route::delete('/notes/{id}', [NoteController::class, 'destroy'])->whereNumber('id');
