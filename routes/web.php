<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\ItemController;
use App\Http\Controllers\LendingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Landing
Route::get('/', fn() => view('landing'))->name('landing');

// Auth
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin
Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');

    // Categories
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');
    Route::put('/categories/{category}', [CategoryController::class, 'update'])->name('categories.update');
    Route::delete('/categories/{category}', [CategoryController::class, 'destroy'])->name('categories.destroy');

    // Items
    Route::get('/items', [ItemController::class, 'adminIndex'])->name('items.index');
    Route::post('/items', [ItemController::class, 'store'])->name('items.store');
    Route::put('/items/{item}', [ItemController::class, 'update'])->name('items.update');
    Route::delete('/items/{item}', [ItemController::class, 'destroy'])->name('items.destroy');
    Route::get('/items/{item}/lendings', [ItemController::class, 'lendingDetail'])->name('items.lendings');
    Route::get('/items/export', [ItemController::class, 'exportExcel'])->name('items.export');

    // Users
    Route::get('/users', [UserController::class, 'adminIndex'])->name('users.index');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');
    Route::put('/users/{user}', [UserController::class, 'update'])->name('users.update');
    Route::delete('/users/{user}', [UserController::class, 'destroy'])->name('users.destroy');
    Route::get('/users/export/{role}', [UserController::class, 'exportExcel'])->name('users.export');
});

// Staff routes
Route::middleware(['role:operator'])->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [StaffController::class, 'dashboard'])->name('dashboard');

    // Items (liat doang)
    Route::get('/items', [ItemController::class, 'staffIndex'])->name('items.index');

    // Lending
    Route::get('/lending', [LendingController::class, 'index'])->name('lending.index');
    Route::post('/lending', [LendingController::class, 'store'])->name('lending.store');
    Route::post('/lending/{lending}/return', [LendingController::class, 'returnItem'])->name('lending.return');
    Route::delete('/lending/{lending}', [LendingController::class, 'destroy'])->name('lending.destroy');
    Route::get('/lending/export', [LendingController::class, 'exportExcel'])->name('lending.export');

    // Own profile
    Route::get('/users/edit', [UserController::class, 'staffEdit'])->name('users.edit');
    Route::put('/users/update', [UserController::class, 'staffUpdate'])->name('users.update');
});
