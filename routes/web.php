<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\GunungController;
use App\Http\Controllers\WeatherController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\User\GunungController as UserGunungController;

Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->name('admin.login.submit');
Route::get('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

Route::middleware(['admin'])->group(function () {
    Route::prefix('admin/gunung')->name('admin.gunung.')->group(function () {
        Route::get('/', [GunungController::class, 'index'])->name('index');
        Route::get('/create', [GunungController::class, 'create'])->name('create');
        Route::post('/', [GunungController::class, 'store'])->name('store');
        Route::get('/{gunung}/edit', [GunungController::class, 'edit'])->name('edit');
        Route::put('/{gunung}', [GunungController::class, 'update'])->name('update');
        Route::delete('/{gunung}', [GunungController::class, 'destroy'])->name('destroy');
        Route::get('/{gunung}/weather', [WeatherController::class, 'getWeather'])->name('weather');
    });
    Route::get('/admin', [WeatherController::class, 'show'])->name('admin.index');
    Route::get('/gunung', [UserGunungController::class, 'index'])->name('user.gunung.index');
    Route::get('/gunung/{gunung}', [UserGunungController::class, 'show'])->name('user.gunung.show');
});
