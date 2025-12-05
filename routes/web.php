<?php

use Illuminate\Support\Facades\Route;
use App\http\Controllers\EntryController;
use App\http\Controllers\EntryCRUDController;
use App\http\Controllers\AuthController;
use App\http\Controllers\HistoryController;
use App\http\Controllers\SearchController;

// Halaman Utama
Route::get('/', [EntryController::class, 'index'])->name('home');

//Login
Route::get('/login', [AuthController::class, 'loginView'])->name('loginPage');
Route::post('/login', [AuthController::class, 'login'])->name('login');

//Register
Route::get('/register', [AuthController::class, 'registerView'])->name('registerPage');
Route::post('/register', [AuthController::class, 'register'])->name('register');

//Logout
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

//History
Route::get('/history', [HistoryController::class, 'index'])->name('history');

//Search Portal
Route::get('/search-portal', [SearchController::class, 'index'])->name('search.portal');

// Admin Routes
Route::middleware(['auth', 'is_admin'])->group(function () {
    // Entry Page
    Route::get('/admin/entries', [EntryCRUDController::class, 'index'])->name('entries.index');
    // Create Entry
    Route::post('/admin/entries/create', [EntryCRUDController::class, 'create'])->name('entries.create');
    // Update Entry
    Route::post('/admin/entries/{id}', [EntryCRUDController::class, 'update'])->name('entries.update');
    // Delete Entry 
    Route::delete('/admin/entries/{id}', [EntryCRUDController::class, 'destroy'])->name('entries.destroy');
});