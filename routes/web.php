<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\movieController;




use App\Http\Controllers\LoginController;
use App\Http\Controllers\RegisterController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\PaymentController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminMovieController;
use App\Http\Controllers\AdminUserController;

Route::redirect('/', '/access/login');

Route::get('/access/login', [LoginController::class, 'index'])->name('access_login');
Route::post('/access/login', [LoginController::class, 'login']);
Route::post('/access/logout', [LoginController::class, 'logout'])->name('access_logout');

Route::get('/access/register', [RegisterController::class, 'index'])->name('access_register');
Route::post('/access/register', [RegisterController::class, 'register']);

Route::middleware('auth')->group(function () {
    Route::get('/home/list', [movieController::class, 'list'])->name('home_list');
    Route::get('/stream/{id}', [movieController::class, 'show'])->name('stream_show');
    Route::get('/stream/{id}/watch/{episode_id?}', [movieController::class, 'watch'])->name('stream_watch');

    Route::get('/home/search', [movieController::class, 'search'])->name('home_search');

    Route::get('/home/favorites', [FavoriteController::class, 'index'])->name('home_favorites');
    Route::post('/stream/{id}/favorite', [FavoriteController::class, 'toggle'])->name('stream_favorite');

    Route::post('/user/payment', [PaymentController::class, 'store'])->name('payment_store');

    Route::get('/user/profile', [ProfileController::class, 'edit'])->name('profile_edit');
    Route::get('/user/my-profile', [ProfileController::class, 'index'])->name('profile_index');
    Route::put('/user/profile', [ProfileController::class, 'update'])->name('profile_update');

    Route::get('/user/payment', [PaymentController::class, 'index'])->name('payment_index');


    // Admin Routes
    // Movies
    Route::get('/admin/movies', [AdminMovieController::class, 'index'])->name('admin_movies_index');
    Route::get('/admin/movies/create', [AdminMovieController::class, 'create'])->name('admin_movies_create');
    Route::post('/admin/movies', [AdminMovieController::class, 'store'])->name('admin_movies_store');
    Route::get('/admin/movies/{stream}/edit', [AdminMovieController::class, 'edit'])->name('admin_movies_edit');
    Route::put('/admin/movies/{stream}', [AdminMovieController::class, 'update'])->name('admin_movies_update');
    Route::delete('/admin/movies/{stream}', [AdminMovieController::class, 'destroy'])->name('admin_movies_destroy');

    // Users
    Route::get('/admin/users', [AdminUserController::class, 'index'])->name('admin_users_index');
    Route::get('/admin/users/{user}/edit', [AdminUserController::class, 'edit'])->name('admin_users_edit');
    Route::put('/admin/users/{user}', [AdminUserController::class, 'update'])->name('admin_users_update');
    Route::delete('/admin/users/{user}', [AdminUserController::class, 'destroy'])->name('admin_users_destroy');
});
