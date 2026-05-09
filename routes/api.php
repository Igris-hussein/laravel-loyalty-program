<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\RewardController;
use App\Http\Controllers\Api\TierController;
use App\Http\Controllers\Api\TransactionController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function (): void {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);

    Route::get('/rewards', [RewardController::class, 'index']);
    Route::get('/rewards/{reward}', [RewardController::class, 'show']);
    Route::get('/tiers', [TierController::class, 'index']);
    Route::get('/tiers/{tier}', [TierController::class, 'show']);

    Route::middleware('auth:sanctum')->group(function (): void {
        Route::match(['post', 'delete'], '/logout', [AuthController::class, 'logout']);
        Route::get('/me', [AuthController::class, 'me']);
        Route::patch('/me', [AuthController::class, 'updateMe']);

        Route::post('/transactions', [TransactionController::class, 'store']);
        Route::get('/transactions', [TransactionController::class, 'index']);
        Route::get('/transactions/{transaction}', [TransactionController::class, 'show']);

        Route::post('/rewards/{reward}/redeem', [RewardController::class, 'redeem']);
        Route::get('/my-rewards', [RewardController::class, 'myRewards']);
    });

    Route::middleware(['auth:sanctum', 'api.admin'])->group(function (): void {
        Route::post('/rewards', [RewardController::class, 'store']);
        Route::patch('/rewards/{reward}', [RewardController::class, 'update']);
        Route::delete('/rewards/{reward}', [RewardController::class, 'destroy']);

        Route::post('/tiers', [TierController::class, 'store']);
        Route::patch('/tiers/{tier}', [TierController::class, 'update']);
        Route::delete('/tiers/{tier}', [TierController::class, 'destroy']);
    });
});
