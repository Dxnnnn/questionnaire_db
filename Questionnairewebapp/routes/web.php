<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\QuestionController;

Route::get('/Question', [QuestionController::class, 'index'])->name('Question');
Route::post('/questions', [QuestionController::class, 'store'])->name('questions.store');
