<?php

use App\Http\Controllers\Admin\AuthorController;
use App\Http\Controllers\Admin\BookController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/books', [PublicController::class, 'books'])->name('public.books');
Route::get('/books/{book}', [PublicController::class, 'showBook'])->name('public.books.show');
Route::get('/authors', [PublicController::class, 'authors'])->name('public.authors');
Route::get('/authors/{author}', [PublicController::class, 'showAuthor'])->name('public.authors.show');

Route::middleware('auth')->get('/dashboard', DashboardController::class)->name('dashboard');

// Admin routes
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', AdminDashboardController::class)->name('dashboard');

    Route::resource('authors', AuthorController::class);
    Route::resource('books', BookController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
