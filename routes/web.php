<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\IndexController;
use App\Http\Controllers\ClaimController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ReportsController;
use App\Http\Controllers\FundraisingController;
use App\Http\Controllers\Ingeniring\DataController;
use App\Http\Controllers\Ingeniring\WebDataController;
use App\Http\Controllers\Ingeniring\GeneratorController;
use App\Http\Controllers\Ingeniring\GeneratorServiceController;

Auth::routes();

Route::prefix('/')->group(function () {
    Route::get('/', [IndexController::class, 'index'])->name('index');
    Route::get('test', [IndexController::class, 'test'])->name('test');
    Route::get('contact', [IndexController::class, 'index'])->name('contact');
    Route::get('gallery', [IndexController::class, 'index'])->name('gallery');
    Route::get('information', [IndexController::class, 'information'])->name('information');
});

Route::prefix('ingeniring/data/{token}')->name('data.')->group(function () {
    Route::get('send', [DataController::class, 'data'])->name('send');
});

Route::middleware('auth')->prefix('/')->group(function () {
    Route::get('home', [HomeController::class, 'index'])->name('home');

    Route::prefix('users')->name('users.')->group(function () {
        Route::get('index', [UserController::class, 'index'])->name('index');
        Route::get('create', [UserController::class, 'create'])->name('create');
        Route::post('store', [UserController::class, 'store'])->name('store');
        Route::get('profile/{id}', [UserController::class, 'profile'])->name('profile');
        Route::post('update', [UserController::class, 'update'])->name('update');
    });

    Route::prefix('houses')->name('houses.')->group(function () {
        Route::get('/', [HouseController::class, 'index'])->name('index');
        Route::get('hosts/{id}', [HouseController::class, 'hosts'])->name('hosts');
    });

    Route::prefix('fundraising')->name('fundraising.')->group(function () {
        Route::get('/', [FundraisingController::class, 'index'])->name('index');
        Route::get('create', [FundraisingController::class, 'create'])->name('create');
    });

    Route::prefix('payments')->name('payments.')->group(function () {
        Route::get('/', [PaymentController::class, 'index'])->name('index');
        Route::get('my', [PaymentController::class, 'my'])->name('my');
        Route::get('create', [PaymentController::class, 'create'])->name('create');
        Route::post('store', [PaymentController::class, 'store'])->name('store');
        Route::post('delete', [PaymentController::class, 'delete'])->name('delete');
    });

    Route::prefix('claims')->name('claims.')->group(function () {
        Route::get('/', [ClaimController::class, 'index'])->name('index');
        Route::get('create', [ClaimController::class, 'create'])->name('create');
        Route::post('store', [ClaimController::class, 'store'])->name('store');
    });

    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('create', [RoleController::class, 'create'])->name('create');
    });

    Route::prefix('permissions')->name('permissions.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');
        Route::get('create', [RoleController::class, 'create'])->name('create');
    });

    Route::prefix('ingeniring')->name('ingeniring.')->group(function () {
        Route::prefix('pump-house')->name('pump-house.')->group(function () {
            Route::prefix('generator')->name('generator.')->group(function () {
                Route::get('/', [GeneratorController::class, 'index'])->name('index');
                Route::get('edit/{id}', [GeneratorController::class, 'edit'])->name('edit');
                Route::get('create', [GeneratorController::class, 'create'])->name('add');
                Route::post('store', [GeneratorController::class, 'store'])->name('store');
                Route::post('update', [GeneratorController::class, 'update'])->name('update');
            });

            Route::prefix('generator-service')->name('generator-service.')->group(function () {
                Route::get('/', [GeneratorServiceController::class, 'index'])->name('index');
                Route::get('create', [GeneratorServiceController::class, 'create'])->name('create');
            });

            Route::prefix('data')->name('data.')->group(function () {
                Route::get('/', [WebDataController::class, 'index'])->name('index');
                Route::post('get', [WebDataController::class, 'getData'])->name('get-data');
            });
        });
    });

    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [ReportsController::class, 'index'])->name('index');
    });
});
