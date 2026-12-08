<?php

use App\Http\Controllers\ExternalApiController;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\CommentController;

Route::apiResource('projects', ProjectController::class);
Route::apiResource('tasks', TaskController::class);
Route::apiResource('tasks.comments', CommentController::class)->shallow();

Route::get('/external-api', [ExternalApiController::class, 'index']);
Route::get('/external-api/{id}', [ExternalApiController::class, 'show'])->whereNumber('id');
Route::post('/external-api', [ExternalApiController::class, 'senddata']);
