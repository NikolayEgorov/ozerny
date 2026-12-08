<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\IndexController;

Route::prefix('/')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('index');
});
