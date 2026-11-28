<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\BookingController;
use App\Http\Middleware\AdminOnly;
use Illuminate\Support\Facades\Route;

Route::get('/', [BookingController::class, 'index'])->name('book');
Route::post('/book', [BookingController::class, 'store'])->name('book.store');
Route::get('/confirmation/{booking}', [BookingController::class, 'confirmation'])->name('confirmation');

Route::match(['get', 'post'], '/admin/login', [AdminController::class, 'login'])->name('admin.login');
Route::middleware(AdminOnly::class)->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin');
    Route::post('/admin/bookings/{booking}/cancel', [AdminController::class, 'cancel'])->name('admin.cancel');
});
