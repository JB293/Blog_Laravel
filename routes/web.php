<?php

use App\Http\Controllers\Auth\registerController;
use App\Http\Controllers\PostController;
use Illuminate\Support\Facades\Route;


Route::get('/register', [RegisterController::class,'showRegistrationForm'])->name('register');

Route::get('/', [PostController::class, 'index'])->name('index');
Route::get('/categories/{category}', [PostController::class, 'postsByCategory'])->name('posts.ByCategory');
Route::get('/tags/{tag}', [PostController::class, 'postByTag'])->name('posts.ByTag');
Route::get('/{post}', [PostController::class, 'show'])->name('show');

