<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\LandingFaqController;
use App\Http\Controllers\Api\LaporanKerusakanController;
use App\Http\Controllers\Api\MerkController;
use App\Http\Controllers\Api\MutasiStokController;
use App\Http\Controllers\Api\PembayaranController;
use App\Http\Controllers\Api\PengajuanPartTambahanController;
use App\Http\Controllers\Api\PengaturanLandingPageController;
use App\Http\Controllers\Api\PengaturanPersentaseController;
use App\Http\Controllers\Api\PengaturanQrisController;
use App\Http\Controllers\Api\PlatformController;
use App\Http\Controllers\Api\QcRiwayatController;
use App\Http\Controllers\Api\RekeningBankController;
use App\Http\Controllers\Api\RiwayatHargaSparepartController;
use App\Http\Controllers\Api\ServisController;
use App\Http\Controllers\Api\ServisPartController;
use App\Http\Controllers\Api\ServisTahapLogController;
use App\Http\Controllers\Api\SparepartController;
use App\Http\Controllers\Api\TipeHpController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])
    ->middleware('throttle:6,1')
    ->name('api.login');

Route::middleware('auth:sanctum')->name('api.')->group(function (): void {
    Route::get('/me', [AuthController::class, 'me'])->name('me');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Resource yang boleh diakses admin, teknisi, atau pelanggan (dibatasi kepemilikan/Policy di controller)
    Route::apiResources([
        'servis' => ServisController::class,
        'servis-parts' => ServisPartController::class,
        'servis-tahap-logs' => ServisTahapLogController::class,
        'pengajuan-part-tambahans' => PengajuanPartTambahanController::class,
        'pembayarans' => PembayaranController::class,
        'laporan-kerusakans' => LaporanKerusakanController::class,
        'qc-riwayats' => QcRiwayatController::class,
    ]);

    // Resource khusus Admin
    Route::middleware('role:admin')->group(function (): void {
        Route::apiResources([
            'users' => UserController::class,
            'platforms' => PlatformController::class,
            'merks' => MerkController::class,
            'tipe-hps' => TipeHpController::class,
            'spareparts' => SparepartController::class,
            'mutasi-stoks' => MutasiStokController::class,
            'riwayat-harga-spareparts' => RiwayatHargaSparepartController::class,
            'pengaturan-persentases' => PengaturanPersentaseController::class,
            'pengaturan-qris' => PengaturanQrisController::class,
            'rekening-banks' => RekeningBankController::class,
            'landing-faqs' => LandingFaqController::class,
            'pengaturan-landing-pages' => PengaturanLandingPageController::class,
        ]);
    });
});
