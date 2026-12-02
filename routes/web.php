<?php

use App\Http\Controllers\ExportController;
use App\Http\Controllers\RiwayatController;
use Illuminate\Support\Facades\Route;

Route::get('/receipt/{path}', [RiwayatController::class, 'receipt'])
    ->where('path', '.*')
    ->name('receipts.file');

Route::get('/exports/{type}', [ExportController::class, 'export'])
    ->middleware(['auth'])
    ->name('exports.download');

Route::get('/', function () {
    return view('welcome');
});
