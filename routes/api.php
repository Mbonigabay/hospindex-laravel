<?php

use App\Http\Controllers\Api\DoctorController;
use App\Http\Controllers\Api\HospitalController;
use App\Http\Controllers\Api\FavoriteController;
use App\Http\Controllers\Api\MetaDataController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

// Public Discovery API
Route::prefix('v1')->group(function () {
    Route::get('/doctors', [DoctorController::class, 'index']);
    Route::get('/doctors/{doctor}', [DoctorController::class, 'show']);

    Route::get('/hospitals', [HospitalController::class, 'index']);
    Route::get('/hospitals/{hospital}', [HospitalController::class, 'show']);

    Route::get('/metadata', [MetaDataController::class, 'index']);
});

// Personal/Authenticated API
Route::prefix('v1')->middleware('auth:api')->group(function () {
    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/toggle', [FavoriteController::class, 'toggle']);
});
