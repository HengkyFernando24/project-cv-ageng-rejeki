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
use App\Http\Controllers\KategoriServisController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');


Route::get('/armadas', [ArmadaController::class, 'index']);
Route::post('/armadas', [ArmadaController::class, 'store']);
Route::put('/armadas/{id}', [ArmadaController::class, 'update']);
Route::delete('/armadas/{id}', [ArmadaController::class, 'destroy']);

// Rute BARU untuk History Mobil
Route::get('/history-mobil', [HistoryMobilController::class, 'index']);
Route::post('/history-mobil', [HistoryMobilController::class, 'store']);
Route::put('/history-mobil/{id}', [HistoryMobilController::class, 'update']);
Route::delete('/history-mobil/{id}', [HistoryMobilController::class, 'destroy']);

// Gunakan apiResource agar lebih ringkas
Route::apiResource('rekap-servis', RekapServisController::class);
Route::apiResource('kategori-servis', KategoriServisController::class); // Diubah jadi apiResource agar seragam
Route::apiResource('muatan', MuatanController::class);
Route::apiResource('asal', AsalController::class);
Route::apiResource('tujuan', TujuanController::class);
Route::apiResource('tahun', TahunController::class);