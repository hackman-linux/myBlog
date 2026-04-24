<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PostController;
use App\Http\Controllers\CommentController;

// ─── Guest Routes ─────────────────────────────────────────────────────────────
Route::get('/', fn() => redirect()->route('login'));

Route::get('/login',     [AuthController::class, 'showLogin'])->name('login');
Route::post('/login',    [AuthController::class, 'login']);
Route::get('/register',  [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);

// ─── Protected Routes ─────────────────────────────────────────────────────────
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Users list
    Route::get('/users', [UserController::class, 'index'])->name('users.index');

    // Feed
    Route::get('/feed', [PostController::class, 'index'])->name('posts.feed');

    // Posts CRUD + reactions
    Route::post('/posts',                  [PostController::class, 'store'])->name('posts.store');
    Route::get('/posts/{post}/edit',       [PostController::class, 'edit'])->name('posts.edit');
    Route::put('/posts/{post}',            [PostController::class, 'update'])->name('posts.update');
    Route::delete('/posts/{post}',         [PostController::class, 'destroy'])->name('posts.destroy');
    Route::post('/posts/{post}/like',      [PostController::class, 'like'])->name('posts.like');
    Route::post('/posts/{post}/dislike',   [PostController::class, 'dislike'])->name('posts.dislike');

    // Comments
    Route::post('/posts/{post}/comments',  [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}',   [CommentController::class, 'destroy'])->name('comments.destroy');

});