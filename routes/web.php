<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\CommentsController;
use App\Http\Controllers\Admin\TagsController;
use App\Http\Controllers\Admin\UsersController;

// Public blog routes
Route::get('/', [BlogController::class, 'index'])->name('blog.index');
Route::get('/post/{post:slug}', [BlogController::class, 'show'])->name('blog.show');
Route::post('/post/{post:slug}/comment', [BlogController::class, 'storeComment'])->name('blog.comment.store');

// Authentication routes
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// Admin routes
Route::middleware(['auth', 'role:admin,editor,writer,seo-expert'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    // Posts management (admin, editor, writer)
    Route::middleware(['role:admin,editor,writer'])->group(function () {
        Route::resource('posts', PostController::class);
    });

    // Comments management (admin, editor)
    Route::middleware(['role:admin,editor'])->group(function () {
        Route::get('comments', [CommentsController::class, 'index'])->name('comments.index');
        Route::get('comments/{comment}', [CommentsController::class, 'show'])->name('comments.show');
        Route::put('comments/{comment}', [CommentsController::class, 'update'])->name('comments.update');
        Route::delete('comments/{comment}', [CommentsController::class, 'destroy'])->name('comments.destroy');
        Route::post('comments/bulk-action', [CommentsController::class, 'bulkAction'])->name('comments.bulk-action');
    });

    // Tags management (admin, editor)
    Route::middleware(['role:admin,editor'])->group(function () {
        Route::resource('tags', TagsController::class);
    });

    // Users management (admin only)
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UsersController::class);
    });
});
