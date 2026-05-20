<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TodoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/todos', [TodoController::class, 'index']);
Route::post('/todos', [TodoController::class, 'store']);
Route::patch('/todos/{todo}/complete', [TodoController::class, 'complete']);
Route::delete('/todos/{todo}', [TodoController::class, 'destroy']); // Route hapus baru
