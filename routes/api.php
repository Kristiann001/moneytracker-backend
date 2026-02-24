<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\WalletController;
use App\Http\Controllers\Api\TransactionController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "api" middleware group. Make something great!
|
*/

Route::prefix('users')->group(function () {
    Route::post('/', [UserController::class, 'store']);
    Route::get('/', [UserController::class, 'index']); // Get all users
    Route::get('/{user}', [UserController::class, 'show']);
});

Route::prefix('wallets')->group(function () {
    Route::post('/', [WalletController::class, 'store']);
    Route::get('/{wallet}', [WalletController::class, 'show']);
    Route::post('/{wallet}/transactions', [TransactionController::class, 'store']);
    Route::get('/{wallet}/transactions', [TransactionController::class, 'show']);
});
