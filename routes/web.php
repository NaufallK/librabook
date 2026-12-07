<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\HandoverController;
use App\Http\Controllers\ShelfController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\BookTransferController;

Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [RegisterController::class, 'register']);

    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/loans', [LoanController::class, 'index'])->name('loans.index');

Route::middleware('role:anggota')->group(function () {
    Route::get('/loans/create', [LoanController::class, 'create'])->name('loans.create');
    Route::post('/loans', [LoanController::class, 'store'])->name('loans.store');
});

    // Khusus untuk role petugas
    Route::middleware('role:petugas')->group(function () {
        Route::resource('categories', CategoryController::class)->except(['show']);
        Route::resource('books', BookController::class);
        Route::resource('shelves', ShelfController::class);
        Route::get('/handovers', [HandoverController::class, 'index'])->name('handovers.index');
        Route::post('/handovers/{loan}', [HandoverController::class, 'store'])->name('handovers.store');
        Route::get('/book-transfers', [BookTransferController::class, 'index'])->name('book-transfers.index');
        Route::post('/book-transfers', [BookTransferController::class, 'store'])->name('book-transfers.store');
    });
});
