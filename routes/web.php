<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ReportsController;

Auth::routes();

Route::prefix('/')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('index');
    Route::get('contact', [IndexController::class, 'index'])->name('contact');
    Route::get('gallery', [IndexController::class, 'index'])->name('gallery');
    Route::get('information', [IndexController::class, 'information'])->name('information');
});

Route::middleware('auth')->prefix('/')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('profile/{id}', [UserController::class, 'profile'])->name('profile');
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
    });
});
