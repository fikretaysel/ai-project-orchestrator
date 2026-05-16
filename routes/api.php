<?php
use App\Http\Controllers\ProjectGenerationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProjectController;
use App\Http\Controllers\WorkflowTaskController;

Route::post('/projects/generate', [ProjectGenerationController::class, 'store']);

Route::get('/projects', [ProjectController::class, 'index']);
Route::get('/projects/{project}', [ProjectController::class, 'show']);
Route::patch(
    '/tasks/{workflowTask}',
    [WorkflowTaskController::class, 'update']
);


Route::get('/tasks', [WorkflowTaskController::class, 'index']);
Route::get('/tasks/{workflowTask}', [WorkflowTaskController::class, 'show']);
Route::patch('/tasks/{workflowTask}', [WorkflowTaskController::class, 'update']);
Route::get('/projects/{project}/stats', [ProjectController::class, 'stats']);
