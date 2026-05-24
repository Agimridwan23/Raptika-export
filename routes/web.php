<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LaporanController;

Route::get('/', function () {
    return response()->json(['message' => 'API is running']);
});
Route::get(
    '/rekayasa/export',
    [LaporanController::class, 'rekayasaExport']
);
Route::get(
    '/intop/export',
    [LaporanController::class, 'intopExport']
);
Route::get(
    '/sadajabar/export',
    [LaporanController::class, 'sadajabarExport']
);
