<?php

use App\Http\Controllers\Api\ListProjectTasksController;
use App\Http\Controllers\Api\ShowProjectController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/projects/{project}', ShowProjectController::class)
    ->middleware(['auth:sanctum', 'project.member'])
    ->name('api.projects.show');

Route::get('/projects/{project}/tasks', ListProjectTasksController::class)
    ->middleware(['auth:sanctum', 'project.member'])
    ->name('api.projects.tasks');
