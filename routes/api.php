<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

// Import controller yang berada BUKAN di dalam folder Api
use App\Http\Controllers\ArmadaController;
use App\Http\Controllers\HistoryMobilController;
use App\Http\Controllers\RekapServisController;
use App\Http\Controllers\MuatanController;
use App\Http\Controllers\AsalController;
use App\Http\Controllers\TujuanController;
use App\Http\Controllers\TahunController;
use App\Http\Controllers\KategoriServisController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GajiKuliController;
use App\Http\Controllers\UangMakanKuliController; 

// Import controller yang khusus berada di dalam folder Api
use App\Http\Controllers\Api\ChangePasswordController;


// Rute yang BISA diakses tanpa login (Public)
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

// Rute yang WAJIB login (Protected)
Route::middleware('auth:sanctum')->group(function () {

    // Auth & User
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/user', function (Request $request) {
        return $request->user();
    });
    Route::post('/change-password', [ChangePasswordController::class, 'update'])
        ->middleware('throttle:5,1'); // maks 5 percobaan per menit

    // Rute Armada
    Route::get('/armadas', [ArmadaController::class, 'index']);
    Route::post('/armadas', [ArmadaController::class, 'store']);
    Route::put('/armadas/{id}', [ArmadaController::class, 'update']);
    Route::delete('/armadas/{id}', [ArmadaController::class, 'destroy']);

    // Rute History Mobil
    Route::get('/history-mobil', [HistoryMobilController::class, 'index']);
    Route::post('/history-mobil', [HistoryMobilController::class, 'store']);
    Route::put('/history-mobil/{id}', [HistoryMobilController::class, 'update']);
    Route::delete('/history-mobil/{id}', [HistoryMobilController::class, 'destroy']);

    // Rute Resource Lainnya
    Route::apiResource('rekap-servis', RekapServisController::class);
    Route::apiResource('kategori-servis', KategoriServisController::class);
    Route::apiResource('muatan', MuatanController::class);
    Route::apiResource('asal', AsalController::class);
    Route::apiResource('tujuan', TujuanController::class);
    Route::apiResource('tahun', TahunController::class);

    // Rute Gaji Kuli
    Route::get('/gaji-kuli', [GajiKuliController::class, 'index']);
    Route::post('/gaji-kuli', [GajiKuliController::class, 'store']);
    Route::delete('/gaji-kuli/{id}', [GajiKuliController::class, 'destroy']);
    Route::put('/gaji-kuli/{id}', [GajiKuliController::class, 'update']);
    
    // Rute Uang Makan Kuli
    Route::prefix('kuli/uang-makan')->group(function () {
        Route::get('/', [UangMakanKuliController::class, 'index']);
        Route::post('/', [UangMakanKuliController::class, 'store']);
        Route::delete('/{id}', [UangMakanKuliController::class, 'destroy']);
        Route::put('/{id}', [UangMakanKuliController::class, 'update']);
    }); // Penutup prefix kuli/uang-makan

}); // <--- INI ADALAH PENUTUP MIDDLEWARE YANG HILANG DI KODE ANDA