<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ItemListController;


// for register user
Route::prefix('user')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/password/update', [AuthController::class, 'password_update']);
});


Route::prefix('reset-password')->group(function () {
    // Generate and send OTP
    Route::post('/otp', [AuthController::class, 'sendOtp'])
        ->name('password.otp.generate')
        ->middleware('throttle:3,1'); // 3 attempts per minute

    // Verify OTP
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])
        ->name('password.otp.verify')
        ->middleware('throttle:5,1'); // 5 attempts per minute

    // Reset password with OTP
    Route::post('/reset', [AuthController::class, 'resetWithOtp'])
        ->name('password.reset')
        ->middleware('throttle:3,1'); // 3 attempts per minute
});



Route::middleware('auth:sanctum')->group(function () {

    // for update user
    Route::prefix('user')->group(function () {
        Route::get('/details', [AuthController::class, 'list']);
        Route::post('/profile', [AuthController::class, 'upload_profile']);
        Route::post('/update', [AuthController::class, 'update']);
        Route::post('/delete', [AuthController::class, 'destroy']);
        Route::get('/active', [AuthController::class, 'active']);
    });



    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/all/itmes', [ItemListController::class, 'all_item_list']);
    Route::get('/get-all-item-list', [ItemListController::class, 'item_list']);
    Route::get('/get-all-rolling-list', [ItemListController::class, 'rolling_list']);
});
