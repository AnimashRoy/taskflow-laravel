<?php

use Illuminate\Support\Facades\Route;
use App\Models\Todo;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return redirect()->route('todos.index');
});

Route::get('/todos', [TodoController::class, 'index'])->name('todos.index');
Route::get('/create', [TodoController::class, 'create'])->name('todos.create');
Route::post('/store', [TodoController::class, 'store'])->name('todos.store');
Route::get('/todos/show{id}', [TodoController::class, 'show'])->name('todos.show');
Route::get('/todos/edit{id}', [TodoController::class, 'edit'])->name('todos.edit');
Route::post('/todos/update{id}', [TodoController::class, 'update'])->name('todos.update');
Route::get('/todos/destroy{id}', [TodoController::class, 'destroy'])->name('todos.destroy');
Route::get('/todos/completed{id}', [TodoController::class, 'completed'])->name('todos.complete');
