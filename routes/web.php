<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AprendizController;

Route::get('/', fn () => redirect()->route('aprendices.index'));
Route::resource('/aprendices', AprendizController::class)
->parameters(['aprendices' => 'aprendiz']);

Route::get('/aprendices/create', [AprendizController::class, 'create'])->name('aprendices.create');
