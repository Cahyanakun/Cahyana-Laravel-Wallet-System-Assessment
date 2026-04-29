<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Api\WalletController;

Route::post('/deposit', [WalletController::class, 'deposit']);
Route::post('/withdraw', [WalletController::class, 'withdraw']);
Route::get('/balance', [WalletController::class, 'getBalance']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
