<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\Dashboard\UserController;
use App\Http\Controllers\Dashboard\CategoryController;
use App\Http\Controllers\Dashboard\DashboardController;

Route::get('/', function () {
    return view('index');
})->name('home');

Route::get('/locale/{lang}', function (string $lang) {
    if (in_array($lang, ['en', 'id', 'jv'])) {
        session(['locale' => $lang]);
    }
    return back();
})->name('locale.switch');

Route::middleware('auth')->group(function () {
    Route::prefix('dashboard')->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::resource('users', UserController::class);
        Route::put('users/{user}/lock', [UserController::class, 'lock'])->name('users.lock');
        Route::put('users/{user}/unlock', [UserController::class, 'unlock'])->name('users.unlock');
        Route::get('export/users', [UserController::class, 'export'])->name('users.export');
        Route::get('import/users', [UserController::class, 'importForm'])->name('users.import.form');
        Route::post('import/users', [UserController::class, 'import'])->name('users.import');

        Route::resource('categories', CategoryController::class);
        Route::get('export/categories', [CategoryController::class, 'export'])->name('categories.export');
        Route::get('import/categories', [CategoryController::class, 'importForm'])->name('categories.import.form');
        Route::post('import/categories', [CategoryController::class, 'import'])->name('categories.import');

        Route::get('notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::get('notifications/{batchId}', [NotificationController::class, 'show'])->name('notifications.show');
    });
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
require __DIR__.'/api.php';
