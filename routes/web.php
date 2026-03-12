<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\ProfileeController;
use App\Http\Controllers\Admin\RwManagerController;
use App\Http\Controllers\Admin\RtManagerController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\StatisticController;
use App\Http\Controllers\Admin\FloodAlertController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

Route::prefix('admin')->name('admin.')->group(function () {
    Route::resource('profiles', ProfileeController::class);
    Route::resource('rw-managers', RwManagerController::class);
    Route::resource('rt-managers', RtManagerController::class);
    Route::resource('services', ServiceController::class);
    Route::resource('posts', PostController::class);
    Route::resource('statistics', StatisticController::class);
    Route::resource('flood-alerts', FloodAlertController::class);
});

require __DIR__.'/auth.php';
