<?php

use App\Http\Controllers\CommentController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\SessionController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

Route::resource('posts', PostController::class);   // auth: কন্ট্রোলারের অ্যাট্রিবিউটে

Route::post('/posts/{post}/comments', [CommentController::class, 'store'])
    ->middleware(['auth', 'throttle:comments'])->name('comments.store');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'create'])->name('register');
    Route::post('/register', [RegisterController::class, 'store']);
    Route::get('/login', [SessionController::class, 'create'])->name('login');
    Route::post('/login', [SessionController::class, 'store'])->middleware('throttle:5,1');
});

Route::post('/logout', [SessionController::class, 'destroy'])
    ->middleware('auth')->name('logout');
