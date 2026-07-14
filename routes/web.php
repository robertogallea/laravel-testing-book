<?php

use App\Http\Controllers\CompleteTaskController;
use App\Http\Controllers\ShowProjectPageController;
use App\Http\Controllers\StoreProjectController;
use App\Http\Controllers\StoreTaskController;
use App\Http\Controllers\UpdateProjectController;
use App\Http\Controllers\UpdateWorkspaceLogoController;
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

Route::get('/projects/{project}', ShowProjectPageController::class)
    ->middleware(['auth', 'project.member'])
    ->name('projects.show');

Route::patch('/projects/{project}', UpdateProjectController::class)
    ->middleware(['auth', 'project.member'])
    ->name('projects.update');

Route::post('/workspaces/{workspace}/projects', StoreProjectController::class)
    ->middleware(['auth', 'workspace.member'])
    ->name('projects.store');

Route::post('/projects/{project}/tasks', StoreTaskController::class)
    ->middleware(['auth', 'project.member'])
    ->name('tasks.store');

Route::post('/workspaces/{workspace}/logo', UpdateWorkspaceLogoController::class)
    ->middleware(['auth', 'workspace.member'])
    ->name('workspaces.logo');
