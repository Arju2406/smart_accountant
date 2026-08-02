<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
*/

Route::middleware('auth:sanctum')->get('/user', function (Request $request) {
    return $request->user();
});

Route::prefix('v1')->group(function () {

    Route::post('/login', [ApiController::class, 'Login']);

    Route::post('/resend-otp', [ApiController::class, 'ResendOtp']);

    Route::post('/verify-otp', [ApiController::class, 'VerifyOtp']);

    Route::post('/save-profile', [ApiController::class, 'UpdateProfile']);

    Route::get('/businessTypeList', [ApiController::class, 'businessTypeList']);

    Route::post('user/image/update', [ApiController::class, 'updateUserImage']);

    Route::post('userinfo', [ApiController::class, 'userinfo']);

    Route::post('/logout', [ApiController::class, 'Logout']);

});