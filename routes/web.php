<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;


Route::get('/', [App\Http\Controllers\TodoController::class, 'index']);
Route::post('/todos', [App\Http\Controllers\TodoController::class, 'postTodo']);
Route::patch('/todos/status/{id}', [App\Http\Controllers\TodoController::class, 'updateStatus']);
Route::get('/todos/update/{id}', [App\Http\Controllers\TodoController::class, 'edit']);
Route::patch('/todos/update/{id}', [App\Http\Controllers\TodoController::class, 'updateTodo']);
Route::patch('/todos/delete/{id}', [App\Http\Controllers\TodoController::class, 'deleteTodo']);




