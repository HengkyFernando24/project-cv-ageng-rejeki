<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\HistoryMobilController;
use App\Http\Controllers\RekapServisController;
use App\Http\Controllers\MuatanController;
use App\Http\Controllers\AsalController;
use App\Http\Controllers\TujuanController;
use App\Http\Controllers\TahunController;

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

Route::apiResource('rekap-servis', RekapServisController::class);

Route::apiResource('muatan', MuatanController::class);
Route::apiResource('asal', AsalController::class);
Route::apiResource('tujuan', TujuanController::class);

Route::apiResource('tahun', TahunController::class);