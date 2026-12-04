<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\PostController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

// ->names('api.posts'): web.php-এর posts.* নামের সাথে যেন সংঘর্ষ না হয় (অধ্যায় ২০)
Route::apiResource('posts', PostController::class)->only(['index', 'show'])
    ->names('api.posts');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', fn (Request $request) => $request->user());   // install:api-এর রাউট
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::apiResource('posts', PostController::class)
        ->only(['store', 'update', 'destroy'])->names('api.posts');
});
