<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AuthController;
use Illuminate\Support\Facades\Gate;

Route::post('/login', [AuthController::class, 'login']);

Route::get('/dashboard', function () {
    Gate::authorize('access-dashboard');

    return response()->json([
        'message' => 'Welcome to admin dashboard'
    ]);
})->middleware('auth:sanctum');

Route::get('/posts', [App\Http\Controllers\API\PostController::class, 'getAllPosts'])->middleware(['auth:sanctum','check.user.role']);

Route::middleware(['auth:sanctum','check.user.role'])->group(function() {
    Route::post('/posts', [App\Http\Controllers\API\PostController::class, 'create']);
    Route::get('/user/post/{post}', [App\Http\Controllers\API\PostController::class, 'getUserByPostId']);
});

Route::get('/posts/{id}', [App\Http\Controllers\API\PostController::class, 'getPostById']);
Route::get('/posts/user/{user_id}', [App\Http\Controllers\API\PostController::class, 'getPostByUserId']);
