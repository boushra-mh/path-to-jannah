<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\PrayerTimesController;
use App\Http\Controllers\Api\QiblaController;
use App\Http\Controllers\Api\QuranController;

Route::get('/prayer-times', [PrayerTimesController::class, 'index']);
Route::get('/qibla', [QiblaController::class, 'index']);
Route::get('/surahs', [QuranController::class, 'surahs']);

Route::get('/surah/{id}', [QuranController::class, 'surah']);
Route::get('/surahAudio/{id}', [QuranController::class, 'surahAudio']);

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
