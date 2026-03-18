<?php

use App\Http\Controllers\Api\TaskController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::get('tasks', [TaskController::class, 'index']);
Route::middleware('set.user')->group(function () {
    Route::apiResource('tasks', TaskController::class)->except(['index', 'show']);

    Route::patch('tasks/{task}/status', [TaskController::class, 'updateStatus']);
    Route::patch('tasks/{task}/unassign', [TaskController::class, 'unassign']);
});
