<?php

use App\Http\Controllers\ArticleController;
use App\Http\Controllers\BookmarkController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;


Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/articles/{article}', [ArticleController::class, 'show'])->name('articles.show');

Route::get('/login', [App\Http\Controllers\Auth\LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [App\Http\Controllers\Auth\LoginController::class, 'login']);
Route::post('/logout', [App\Http\Controllers\Auth\LoginController::class, 'logout'])->name('logout');
Route::get('/register', [App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [App\Http\Controllers\Auth\RegisterController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::prefix('bookmarks')->name('bookmarks.')->group(function () {
        Route::get('/', [BookmarkController::class, 'index'])->name('index');
        Route::post('/toggle/{article}', [BookmarkController::class, 'toggle'])->name('toggle');
        Route::delete('/{article}', [BookmarkController::class, 'destroy'])->name('destroy');
    });

    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/csv', [App\Http\Controllers\ExportController::class, 'csv'])->name('csv');
        Route::get('/bookmarks/csv', [App\Http\Controllers\ExportController::class, 'bookmarksCsv'])->name('bookmarks.csv');
    });
});
