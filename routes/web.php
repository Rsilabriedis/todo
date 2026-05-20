<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ToDoController;
use App\Http\Controllers\DiaryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos', [ToDoController::class, 'index']);
Route::post('/todos', [ToDoController::class, 'store']);
Route::get('/todos/create', [ToDoController::class, 'create']);
Route::get('/todos/{todo}/edit', [ToDoController::class, 'edit']);
Route::patch('/todos/{todo}', [ToDoController::class, 'update']);
Route::put('/todos/{todo}', [ToDoController::class, 'update']);
Route::get('/todos/{todo}', [ToDoController::class, 'show']);

Route::get('/diaries', [DiaryController::class, 'index']);
Route::post('/diaries', [DiaryController::class, 'store']);
Route::get('/diaries/create', [DiaryController::class, 'create']);
Route::get('/diaries/{diary}', [DiaryController::class, 'show']);
