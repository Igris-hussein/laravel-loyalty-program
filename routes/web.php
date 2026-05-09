<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\RedemptionController;
use App\Http\Controllers\Admin\RewardController;
use App\Http\Controllers\Admin\TierController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Web\LoginController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store']);
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

Route::prefix('admin')
    ->middleware(['auth', 'admin'])
    ->name('admin.')
    ->group(function (): void {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::resource('users', UserController::class)->only(['index', 'show']);
        Route::resource('tiers', TierController::class);
        Route::resource('rewards', RewardController::class);
        Route::get('transactions', [TransactionController::class, 'index'])->name('transactions.index');
        Route::resource('redemptions', RedemptionController::class)->only(['index', 'update']);
    });
