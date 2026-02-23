<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::controller(\App\Http\Controllers\StudentController::class)->group(function () {
    Route::get('/', 'landing')->name('home');
    Route::get('/catalog', 'index')->name('catalog');
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/borrow/{item}', 'createBorrow')->name('borrow.create');
        Route::post('/borrow/{item}', 'storeBorrow')->name('borrow.store');
        Route::get('/history', 'history')->name('history');
    });
});

Route::middleware(['auth', 'verified', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [\App\Http\Controllers\AdminController::class, 'index'])->name('dashboard');
    
    Route::resource('categories', \App\Http\Controllers\CategoryController::class);
    Route::resource('items', \App\Http\Controllers\ItemController::class);

    Route::controller(\App\Http\Controllers\AdminBorrowingController::class)->prefix('borrowings')->name('borrowings.')->group(function () {
        Route::get('/', 'index')->name('index');
        Route::patch('/{borrowing}/approve', 'approve')->name('approve');
        Route::patch('/{borrowing}/reject', 'reject')->name('reject');
        Route::patch('/{borrowing}/return', 'returnItem')->name('return');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
