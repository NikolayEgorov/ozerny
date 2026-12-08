<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

Route::prefix('/')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('index');
    Route::get('contact', [IndexController::class, 'index'])->name('contact');
    Route::get('login', [IndexController::class, 'login'])->name('login');
    Route::get('gallery', [IndexController::class, 'index'])->name('gallery');
    Route::get('about', [IndexController::class, 'index'])->name('about');
});
