<?php

use App\Http\Controllers\TodoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('todos.index');
});

// Resource route — generates all 7 CRUD routes automatically
Route::resource('todos', TodoController::class);
