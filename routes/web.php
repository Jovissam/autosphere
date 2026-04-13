<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\CarController;
use App\Http\Controllers\CommentController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PageController;
use Illuminate\Support\Facades\Route;

Route::get('/', [CarController::class, 'index'])->name('home');
Route::get('/cars/{id}', [CarController::class, 'show'])->name('cars.show');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::middleware('auth')->group(function (): void {
    Route::post('/comments', [CommentController::class, 'store'])->name('comments.store');
    Route::delete('/comments/{comment}', [CommentController::class, 'destroy'])->name('comments.destroy');
    Route::post('/favorites/{car}', [FavoriteController::class, 'store'])->name('favorites.store');
    Route::delete('/favorites/{car}', [FavoriteController::class, 'destroy'])->name('favorites.destroy');
});

Route::middleware(['auth', 'admin.basic'])->prefix('admin/cars')->name('admin.cars.')->group(function (): void {
    Route::get('/', [CarController::class, 'index'])->name('index');
    Route::get('/create', [CarController::class, 'create'])->name('create');
    Route::post('/store', [CarController::class, 'store'])->name('store');
    Route::get('/edit/{id}', [CarController::class, 'edit'])->name('edit');
    Route::match(['put', 'patch'], '/update/{id}', [CarController::class, 'update'])->name('update');
    Route::delete('/delete/{id}', [CarController::class, 'destroy'])->name('destroy');
});

Route::middleware(['auth', 'admin.basic'])->prefix('admin')->name('admin.')->group(function (): void {
    Route::get('/users', [AdminController::class, 'users'])->name('users.index');
    Route::get('/comments', [AdminController::class, 'comments'])->name('comments.index');
    Route::get('/visitor-logs', [AdminController::class, 'visitorLogs'])->name('visitor-logs.index');
});

require __DIR__.'/auth.php';
