<?php

use App\Http\Controllers\Admin\AkunController;
use App\Http\Controllers\Admin\BatalKhususPartTambahanController;
use App\Http\Controllers\Admin\CatatDpController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\DiagnosaController as AdminDiagnosaController;
use App\Http\Controllers\Admin\HapusStrukController;
use App\Http\Controllers\Admin\KategoriHpController;
use App\Http\Controllers\Admin\KeputusanAdminController;
use App\Http\Controllers\Admin\LabelKerusakanController;
use App\Http\Controllers\Admin\LandingFaqController;
use App\Http\Controllers\Admin\LaporanController as AdminLaporanController;
use App\Http\Controllers\Admin\MerkController;
use App\Http\Controllers\Admin\MulaiPerbaikanController;
use App\Http\Controllers\Admin\PartTambahanController as AdminPartTambahanController;
use App\Http\Controllers\Admin\PengaturanLandingPageController;
use App\Http\Controllers\Admin\PengaturanPembayaranController;
use App\Http\Controllers\Admin\PengaturanPersentaseController;
use App\Http\Controllers\Admin\PenyerahanController as AdminPenyerahanController;
use App\Http\Controllers\Admin\PerbaikanQcController as AdminPerbaikanQcController;
use App\Http\Controllers\Admin\PersetujuanController as AdminPersetujuanController;
use App\Http\Controllers\Admin\RekeningBankController;
use App\Http\Controllers\Admin\ResetPasswordPelangganController;
use App\Http\Controllers\Admin\ServisBatalController;
use App\Http\Controllers\Admin\ServisController as AdminServisController;
use App\Http\Controllers\Admin\ServisPartStokController;
use App\Http\Controllers\Admin\SparepartController;
use App\Http\Controllers\Admin\StokMutasiController;
use App\Http\Controllers\Admin\StokPenggantiController;
use App\Http\Controllers\Admin\StrukAwalController;
use App\Http\Controllers\Admin\TipeHpController;
use App\Http\Controllers\Admin\ToggleAkunStatusController;
use App\Http\Controllers\Admin\ToggleMerkStatusController;
use App\Http\Controllers\Admin\WakiliPelangganController;
use App\Http\Controllers\DashboardRedirectController;
use App\Http\Controllers\Pelanggan\PartTambahanController as PelangganPartTambahanController;
use App\Http\Controllers\Pelanggan\PersetujuanController as PelangganPersetujuanController;
use App\Http\Controllers\Pelanggan\ServisController as PelangganServisController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QrisImageController;
use App\Http\Controllers\ServisFotoAwalController;
use App\Http\Controllers\ServisFotoDiagnosaController;
use App\Http\Controllers\ServisFotoKerusakanController;
use App\Http\Controllers\Teknisi\DiagnosaController as TeknisiDiagnosaController;
use App\Http\Controllers\Teknisi\KirimQcController;
use App\Http\Controllers\Teknisi\LaporanController as TeknisiLaporanController;
use App\Http\Controllers\Teknisi\LaporanKerusakanController;
use App\Http\Controllers\Teknisi\PerbaikanController as TeknisiPerbaikanController;
use App\Http\Controllers\Teknisi\PersetujuanController as TeknisiPersetujuanController;
use App\Http\Controllers\Teknisi\QcController as TeknisiQcController;
use App\Http\Controllers\Teknisi\TugasController;
use App\Http\Controllers\TrackingController;
use Illuminate\Support\Facades\Route;

Route::get('/', TrackingController::class)->name('home');
Route::get('/tracking', TrackingController::class)->name('tracking.index');

Route::get('/dashboard', DashboardRedirectController::class)
    ->middleware(['auth', 'password.changed'])
    ->name('dashboard');

Route::middleware(['auth', 'password.changed'])->group(function () {
    Route::get('/servis/{servis}/foto-awal', ServisFotoAwalController::class)->name('servis.foto-awal');
    Route::get('/servis/{servis}/foto-diagnosa/{index}', ServisFotoDiagnosaController::class)->name('servis.foto-diagnosa');
    Route::get('/servis/{servis}/foto-kerusakan/{laporan}', ServisFotoKerusakanController::class)->name('servis.foto-kerusakan');
    Route::get('/metode-pembayaran/qris', QrisImageController::class)->name('metode-pembayaran.qris');

    Route::prefix('admin')->name('admin.')->middleware('role:admin')->group(function () {
        Route::get('/dashboard', AdminDashboardController::class)->name('dashboard');

        Route::prefix('servis')->name('servis.')->group(function () {
            Route::get('/', [AdminServisController::class, 'index'])->name('index');
            Route::get('/penerimaan', [AdminServisController::class, 'create'])->name('create');
            Route::post('/penerimaan', [AdminServisController::class, 'store'])->name('store');
            Route::get('/{servis}/struk-awal', [StrukAwalController::class, 'show'])->name('struk-awal');
            Route::post('/{servis}/reset-password-pelanggan', ResetPasswordPelangganController::class)->name('reset-password-pelanggan');
            Route::get('/{servis}/diagnosa', [AdminDiagnosaController::class, 'show'])->name('diagnosa');
            Route::delete('/{servis}/hapus-struk', [HapusStrukController::class, 'destroy'])->name('hapus-struk');

            Route::get('/{servis}/persetujuan', [AdminPersetujuanController::class, 'show'])->name('persetujuan');
            Route::post('/{servis}/persetujuan/keputusan', KeputusanAdminController::class)->name('persetujuan.keputusan');
            Route::post('/{servis}/persetujuan/wakili', WakiliPelangganController::class)->name('persetujuan.wakili');
            Route::post('/{servis}/persetujuan/dp', CatatDpController::class)->name('persetujuan.dp');
            Route::post('/{servis}/persetujuan/part/{servisPart}/keluarkan', [ServisPartStokController::class, 'keluarkan'])->name('persetujuan.stok.keluarkan');
            Route::post('/{servis}/persetujuan/part/{servisPart}/kembalikan', [ServisPartStokController::class, 'kembalikan'])->name('persetujuan.stok.kembalikan');
            Route::post('/{servis}/persetujuan/mulai-perbaikan', MulaiPerbaikanController::class)->name('persetujuan.mulai-perbaikan');

            Route::get('/{servis}/part-tambahan', [AdminPartTambahanController::class, 'show'])->name('part-tambahan');
            Route::post('/{servis}/part-tambahan/{pengajuan}/keputusan', [AdminPartTambahanController::class, 'keputusan'])->name('part-tambahan.keputusan');
            Route::post('/{servis}/part-tambahan/{pengajuan}/wakili', [AdminPartTambahanController::class, 'wakili'])->name('part-tambahan.wakili');
            Route::post('/{servis}/part-tambahan/part/{part}/keluarkan', [AdminPartTambahanController::class, 'keluarkanStok'])->name('part-tambahan.stok.keluarkan');
            Route::post('/{servis}/part-tambahan/{pengajuan}/lanjut', [AdminPartTambahanController::class, 'lanjut'])->name('part-tambahan.lanjut');
            Route::post('/{servis}/part-tambahan/{pengajuan}/batal-khusus', BatalKhususPartTambahanController::class)->name('part-tambahan.batal-khusus');

            Route::get('/{servis}/perbaikan-qc', [AdminPerbaikanQcController::class, 'show'])->name('perbaikan-qc');
            Route::post('/{servis}/kerusakan/{laporan}/label', LabelKerusakanController::class)->name('kerusakan.label');
            Route::delete('/{servis}/kerusakan/{laporan}/label', [LabelKerusakanController::class, 'destroy'])->name('kerusakan.label.destroy');
            Route::post('/{servis}/kerusakan/{laporan}/stok-pengganti', StokPenggantiController::class)->name('kerusakan.stok-pengganti');

            Route::get('/{servis}/penyerahan', [AdminPenyerahanController::class, 'show'])->name('penyerahan');
            Route::get('/{servis}/struk-selesai', [AdminPenyerahanController::class, 'strukSelesai'])->name('struk-selesai');
            Route::post('/{servis}/penyerahan/pelunasan', [AdminPenyerahanController::class, 'pelunasan'])->name('penyerahan.pelunasan');
            Route::post('/{servis}/penyerahan/selesai', [AdminPenyerahanController::class, 'selesai'])->name('penyerahan.selesai');
            Route::get('/{servis}/batal', [ServisBatalController::class, 'show'])->name('batal');
            Route::post('/{servis}/batal/bayar-diagnosa', [ServisBatalController::class, 'bayarDiagnosa'])->name('batal.bayar-diagnosa');
        });

        Route::resource('akun', AkunController::class)->only(['index', 'store', 'update']);
        Route::patch('/akun/{akun}/toggle-status', ToggleAkunStatusController::class)->name('akun.toggle-status');

        Route::get('/kategori-hp', [KategoriHpController::class, 'index'])->name('kategori-hp.index');
        Route::resource('merks', MerkController::class)->only(['store', 'update']);
        Route::patch('/merks/{merk}/toggle-status', ToggleMerkStatusController::class)->name('merks.toggle-status');
        Route::resource('tipe-hps', TipeHpController::class)->only(['store', 'update', 'destroy']);

        Route::resource('stok-sparepart', SparepartController::class)
            ->parameters(['stok-sparepart' => 'sparepart'])
            ->only(['index', 'store', 'update', 'destroy']);
        Route::post('/stok-sparepart/{sparepart}/mutasi', [StokMutasiController::class, 'store'])->name('stok-sparepart.mutasi.store');

        Route::get('/laporan', [AdminLaporanController::class, 'index'])->name('laporan.index');
        Route::get('/laporan/cetak', [AdminLaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('/pengaturan-persentase', [PengaturanPersentaseController::class, 'index'])->name('pengaturan.index');
        Route::put('/pengaturan-persentase', [PengaturanPersentaseController::class, 'update'])->name('pengaturan.update');

        Route::get('/pengaturan-pembayaran', [PengaturanPembayaranController::class, 'index'])->name('pengaturan-pembayaran.index');
        Route::put('/pengaturan-pembayaran/qris', [PengaturanPembayaranController::class, 'upsertQris'])->name('pengaturan-pembayaran.qris.upsert');
        Route::delete('/pengaturan-pembayaran/qris', [PengaturanPembayaranController::class, 'destroyQris'])->name('pengaturan-pembayaran.qris.destroy');
        Route::post('/pengaturan-pembayaran/rekening', [RekeningBankController::class, 'store'])->name('pengaturan-pembayaran.rekening.store');
        Route::put('/pengaturan-pembayaran/rekening/{rekeningBank}', [RekeningBankController::class, 'update'])->name('pengaturan-pembayaran.rekening.update');
        Route::delete('/pengaturan-pembayaran/rekening/{rekeningBank}', [RekeningBankController::class, 'destroy'])->name('pengaturan-pembayaran.rekening.destroy');

        Route::get('/pengaturan-landing-page', [PengaturanLandingPageController::class, 'index'])->name('pengaturan-landing.index');
        Route::post('/pengaturan-landing-page/faq', [LandingFaqController::class, 'store'])->name('pengaturan-landing.faq.store');
        Route::put('/pengaturan-landing-page/faq/{landingFaq}', [LandingFaqController::class, 'update'])->name('pengaturan-landing.faq.update');
        Route::delete('/pengaturan-landing-page/faq/{landingFaq}', [LandingFaqController::class, 'destroy'])->name('pengaturan-landing.faq.destroy');
        Route::put('/pengaturan-landing-page/kontak', [PengaturanLandingPageController::class, 'upsertKontak'])->name('pengaturan-landing.kontak.upsert');
        Route::delete('/pengaturan-landing-page/kontak', [PengaturanLandingPageController::class, 'destroyKontak'])->name('pengaturan-landing.kontak.destroy');
        Route::put('/pengaturan-landing-page/alamat', [PengaturanLandingPageController::class, 'upsertAlamat'])->name('pengaturan-landing.alamat.upsert');
        Route::delete('/pengaturan-landing-page/alamat', [PengaturanLandingPageController::class, 'destroyAlamat'])->name('pengaturan-landing.alamat.destroy');
        Route::put('/pengaturan-landing-page/operasional', [PengaturanLandingPageController::class, 'upsertOperasional'])->name('pengaturan-landing.operasional.upsert');
        Route::delete('/pengaturan-landing-page/operasional', [PengaturanLandingPageController::class, 'destroyOperasional'])->name('pengaturan-landing.operasional.destroy');
    });

    Route::prefix('teknisi')->name('teknisi.')->middleware('role:teknisi')->group(function () {
        Route::get('/dashboard', [TugasController::class, 'index'])->name('dashboard');
        Route::get('/servis/{servis}/diagnosa', [TeknisiDiagnosaController::class, 'show'])->name('servis.diagnosa');
        Route::post('/servis/{servis}/diagnosa', [TeknisiDiagnosaController::class, 'store'])->name('servis.diagnosa.store');
        Route::get('/servis/{servis}/persetujuan', [TeknisiPersetujuanController::class, 'show'])->name('servis.persetujuan');
        Route::get('/servis/{servis}/perbaikan', [TeknisiPerbaikanController::class, 'show'])->name('servis.perbaikan');
        Route::post('/servis/{servis}/perbaikan/kerusakan', [LaporanKerusakanController::class, 'store'])->name('servis.perbaikan.kerusakan.store');
        Route::delete('/servis/{servis}/perbaikan/kerusakan/{laporan}', [LaporanKerusakanController::class, 'destroy'])->name('servis.perbaikan.kerusakan.destroy');
        Route::post('/servis/{servis}/perbaikan/kirim-qc', KirimQcController::class)->name('servis.perbaikan.kirim-qc');
        Route::get('/servis/{servis}/qc-penyerahan', [TeknisiQcController::class, 'show'])->name('servis.qc-penyerahan');
        Route::post('/servis/{servis}/qc', [TeknisiQcController::class, 'store'])->name('servis.qc.store');
        Route::get('/laporan', [TeknisiLaporanController::class, 'index'])->name('laporan.index');
    });

    Route::prefix('pelanggan')->name('pelanggan.')->middleware('role:pelanggan')->group(function () {
        Route::get('/dashboard', [PelangganServisController::class, 'index'])->name('dashboard');
        Route::get('/servis/{servis}/diagnosa', [PelangganServisController::class, 'showDiagnosa'])->name('servis.diagnosa');
        Route::get('/servis/{servis}/persetujuan', [PelangganPersetujuanController::class, 'show'])->name('servis.persetujuan');
        Route::post('/servis/{servis}/persetujuan', [PelangganPersetujuanController::class, 'store'])->name('servis.persetujuan.store');
        Route::post('/servis/{servis}/part-tambahan/{pengajuan}/keputusan', [PelangganPartTambahanController::class, 'keputusan'])->name('servis.part-tambahan.keputusan');
        Route::get('/servis/{servis}/perbaikan-qc', [PelangganServisController::class, 'showPerbaikanQc'])->name('servis.perbaikan-qc');
        Route::get('/servis/{servis}/penyerahan', [PelangganServisController::class, 'showPenyerahan'])->name('servis.penyerahan');
        Route::get('/servis/{servis}/batal', [PelangganServisController::class, 'showBatal'])->name('servis.batal');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

require __DIR__.'/auth.php';
