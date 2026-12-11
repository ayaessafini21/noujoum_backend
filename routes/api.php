<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

//Route::get('/user', function (Request $request) {
//    return $request->user();
//})->middleware('auth:sanctum');

Route::middleware('throttle:api')->group(function () {
    Route::get('/news', [\App\Http\Controllers\NewsController::class, 'index']);
});
Route::post('/contact', [\App\Http\Controllers\SenderController::class, 'store'])->middleware('throttle:contact');
