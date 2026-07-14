<?php

use App\Http\Controllers\CompleteTaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Placeholder: redirect target of the `auth` middleware for unauthenticated users
// (used by the authentication feature tests). A real login page will live elsewhere.
Route::get('/login', function () {
    return view('welcome');
})->name('login');

Route::patch('/tasks/{task}/complete', CompleteTaskController::class)
    ->middleware('auth')
    ->name('tasks.complete');
