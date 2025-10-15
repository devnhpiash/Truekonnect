<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Route::get('/user', function (Request $request) {
//     return $request->user();
// })->middleware('auth:sanctum');

Route::prefix('app')->group(function(){
    // Route::post('signup',);
    // Route::post('signin',);
    // Route::post('forgot-password',);
    // Route::post('send-otp',);
    // Route::post('verify-otp',);
    // Route::post('new-password',);
});
