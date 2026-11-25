<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\TodoApiController;

Route::get('/todos', [TodoApiController::class, 'index']);
Route::post('/todos', [TodoApiController::class, 'store']);
Route::get('/todos/{id}', [TodoApiController::class, 'show']);
Route::put('/todos/{id}', [TodoApiController::class, 'update']);
Route::delete('/todos/{id}', [TodoApiController::class, 'destroy']);
Route::patch('/todos/{id}/completed', [TodoApiController::class, 'completed']);
