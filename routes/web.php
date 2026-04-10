<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;

Auth::routes();

// Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

Route::get('/', [App\Http\Controllers\Frontend\FrontEndController::class, 'index']);

Route::get('tutorial/{category_slug}', [App\Http\Controllers\Frontend\FrontEndController::class, 'viewCategoryPost']);

Route::get('/tutorial/{category_slug}/{post_slug}', [App\Http\Controllers\Frontend\FrontEndController::class, 'viewPost']);




Route::prefix('admin')->middleware(['auth', 'isAdmin'])->group(function () {

    // Dash Board

    Route::get('/dashboard', [App\Http\Controllers\Admin\DashboardController::class, 'index']);

    // Category

    Route::get('/category', [App\Http\Controllers\Admin\CategoryController::class, 'index']);

    Route::get('/add-category', [App\Http\Controllers\Admin\CategoryController::class, 'create']);

    Route::post('/add-category', [App\Http\Controllers\Admin\CategoryController::class, 'store']);

    Route::get('/edit-category/{category_id}', [App\Http\Controllers\Admin\CategoryController::class, 'edit']);

    Route::put('/update-category/{category_id}', [App\Http\Controllers\Admin\CategoryController::class, 'update']);

    Route::post('delete-category', [App\Http\Controllers\Admin\CategoryController::class, 'destroy']);

    // Posts

    Route::get('posts', [App\Http\Controllers\Admin\PostController::class, 'index']);

    Route::get('add-post', [App\Http\Controllers\Admin\PostController::class, 'create']);

    Route::post('add-post', [App\Http\Controllers\Admin\PostController::class, 'store']);

    Route::get('post/{post_id}', [App\Http\Controllers\Admin\PostController::class, 'edit']);

    Route::put('update-post/{post_id}', [App\Http\Controllers\Admin\PostController::class, 'update']);

    Route::get('delete-post/{post_id}', [App\Http\Controllers\Admin\PostController::class, 'destroy']);

    // Users

    Route::get('users', [App\Http\Controllers\Admin\UserController::class, 'index']);

    Route::get('user/{user_id}', [App\Http\Controllers\Admin\UserController::class, 'edit']);

    Route::put('update-user/{user_id}', [App\Http\Controllers\Admin\UserController::class, 'update']);
});
