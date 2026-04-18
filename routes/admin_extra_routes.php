<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\DepartmentController;
use App\Http\Controllers\Admin\ForumController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    // Users Management
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/create', [UserController::class, 'create'])->name('users.create');
    Route::post('/users', [UserController::class, 'store'])->name('users.store');

    // Categories Management
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/categories/create', [CategoryController::class, 'create'])->name('categories.create');
    Route::post('/categories', [CategoryController::class, 'store'])->name('categories.store');

    // Departments Management
    Route::get('/departments', [DepartmentController::class, 'index'])->name('departments.index');
    Route::get('/departments/create', [DepartmentController::class, 'create'])->name('departments.create');
    Route::post('/departments', [DepartmentController::class, 'store'])->name('departments.store');

    // Forum Moderation
    Route::get('/forum', [ForumController::class, 'index'])->name('forum.index');
    Route::post('/forum/settings', [ForumController::class, 'updateSettings'])->name('forum.settings.update');
    Route::post('/forum/bans', [ForumController::class, 'ban'])->name('forum.bans.store');
    Route::put('/forum/bans/{ban}/unban', [ForumController::class, 'unban'])->name('forum.bans.unban');
});
