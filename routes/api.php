<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\HistoryMobilController;




Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/armadas', [ArmadaController::class, 'index']); // Ambil data
Route::post('/armadas', [ArmadaController::class, 'store']); // Simpan data baru
Route::put('/armadas/{id}', [ArmadaController::class, 'update']); // Edit data
Route::delete('/armadas/{id}', [ArmadaController::class, 'destroy']); // Hapus data

// Rute BARU untuk History Mobil
Route::get('/history-mobil', [HistoryMobilController::class, 'index']);
Route::post('/history-mobil', [HistoryMobilController::class, 'store']);
Route::put('/history-mobil/{id}', [HistoryMobilController::class, 'update']);
Route::delete('/history-mobil/{id}', [HistoryMobilController::class, 'destroy']);