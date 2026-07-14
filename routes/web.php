<?php

use App\Http\Controllers\CompleteTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::patch('/tasks/{task}/complete', CompleteTaskController::class)
    ->middleware('auth')
    ->name('tasks.complete');
