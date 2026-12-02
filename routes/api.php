<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KendaraanController;
use App\Http\Controllers\OCRController;
use App\Http\Controllers\OperasionalController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/user', [AuthController::class, 'user']);
    Route::get('/me', [AuthController::class, 'user']);
    Route::put('/user', [ProfileController::class, 'updateProfile']);
    Route::put('/profile', [ProfileController::class, 'updateProfile']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard-stats', [DashboardController::class, 'getStats']);
    Route::get('/dashboard', [DashboardController::class, 'getStats']);

    Route::get('/riwayats', [RiwayatController::class, 'index']);
    Route::get('/riwayat', [RiwayatController::class, 'index']);
    Route::get('/riwayats/{riwayat}', [RiwayatController::class, 'show']);
    Route::get('/riwayat/{riwayat}', [RiwayatController::class, 'show']);
    Route::post('/riwayats', [RiwayatController::class, 'store']);
    Route::post('/riwayat', [RiwayatController::class, 'store']);

    Route::get('/operasionals', [OperasionalController::class, 'index']);
    Route::get('/operasional', [OperasionalController::class, 'index']);
    Route::post('/operasionals', [OperasionalController::class, 'store']);
    Route::post('/operasional', [OperasionalController::class, 'store']);

    Route::get('/kendaraans', [KendaraanController::class, 'index']);
    Route::get('/kendaraan', [KendaraanController::class, 'index']);
});

Route::post('/ocr', [OCRController::class, 'scan']);
