<?php

use App\Http\Controllers\Admin\HariLiburController;
use App\Http\Controllers\Auth\SiswaLoginController;
use App\Http\Controllers\QrDisplayController;
use App\Http\Controllers\Siswa\SiswaDashboardController;
use App\Http\Controllers\Siswa\SiswaScanController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\PengaturanController;
use App\Http\Controllers\Admin\RekapKehadiranController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\TahunAjaranController;
use App\Http\Controllers\Admin\WaliKelasController;

use App\Http\Controllers\Guru\AbsensiController;
use App\Http\Controllers\Guru\KehadiranController;
use App\Http\Controllers\Guru\RekapAbsensiController;
use App\Http\Controllers\HomeController;
use App\Http\Middleware\isAdmin;
use App\Http\Middleware\isGuru;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Auth::routes(['register' => false]);

Route::get('/', function () {
    return redirect()->route('admin.dashboard');
})->name('landing');

Route::get('/masuk', function () {
    return redirect()->route('admin.dashboard');
});

// storeQr dipakai oleh admin & guru, cukup auth
Route::middleware(['auth'])->group(function () {
    Route::post('absensi/storeQr', [AbsensiController::class, 'storeQr'])->name('absensi.storeQr');
    Route::get('panduan', fn() => view('pages.panduan', ['title' => 'Panduan & Fitur']))->name('panduan');
    Route::get('scanner', [HomeController::class, 'scannerPage'])->name('scanner');
    Route::get('scanner/activity', [HomeController::class, 'scannerActivity'])->name('scanner.activity');

    Route::get('qr-display', [QrDisplayController::class, 'display'])->name('qr-display');
    Route::get('qr-display/token', [QrDisplayController::class, 'token'])->name('qr-display.token');
});

Route::middleware(['auth', isGuru::class])
    ->group(function () {
        Route::get('/dashboard', [HomeController::class, 'dashboardGuru'])->name('guru.dashboard');
        Route::get('/absensi/{kelasId}', [AbsensiController::class, 'show'])->name('absensi.show');
        Route::get('/absensi/{kelasId}/data', [AbsensiController::class, 'data'])->name('absensi.data');
        Route::post('absensi/storeManual', [AbsensiController::class, 'storeManual'])->name('absensi.storeManual');


        Route::get('kehadiran/{id}', [KehadiranController::class, 'show'])->name('kehadiran.show');
        Route::get('kehadiran/{id}/detail/{tanggal}', [KehadiranController::class, 'detail'])->name('kehadiran.detail');

        Route::get('rekap-absensi', [RekapAbsensiController::class, 'index'])->name('rekap-absensi.index');
        Route::get('rekap-absensi/{id}', [RekapAbsensiController::class, 'show'])->name('rekap-absensi.show');
        Route::get('rekap-absensi/{id}/export-excel', [RekapAbsensiController::class, 'exportExcel'])->name('rekap-absensi.export-excel');
    });

Route::middleware(['auth', isAdmin::class])
    ->prefix('admin')
    ->group(function () {
        Route::get('/', [HomeController::class, 'dashboardAdmin'])->name('admin.dashboard');
        Route::resource('tahun-ajaran', TahunAjaranController::class);
        Route::resource('wali-kelas', WaliKelasController::class);
        Route::resource('kelas', KelasController::class);

        Route::resource('siswa', SiswaController::class);
        Route::prefix('siswa')->group(function () {
            Route::get('kelas/{id}', [SiswaController::class, 'filterKelas'])->name('siswa.filter');
            Route::get('download-qr-code/{id}', [SiswaController::class, 'qrCodedownload'])->name('siswa.qr-code.download');
            Route::get('download-kartu-pelajar/{id}', [SiswaController::class, 'kartuPelajarDownload'])->name('siswa.kartu-pelajar.download');

            Route::post('import', [SiswaController::class, 'import'])->name('siswa.import');
            Route::get('create/import', [SiswaController::class, 'showImportForm'])->name('siswa.import.show');
            Route::get('export/kelas', [SiswaController::class, 'export'])->name('siswa.export');
            Route::get('export/kelas/{kelas}', [SiswaController::class, 'export'])->name('siswa.export.kelas');
        });

        Route::get('pengaturan', [PengaturanController::class, 'index'])->name('pengaturan.index');
        Route::post('pengaturan', [PengaturanController::class, 'update'])->name('pengaturan.update');

        Route::get('kehadiran', [RekapKehadiranController::class, 'kehadiran'])->name('admin.kehadiran');
        Route::get('kehadiran/{id}', [RekapKehadiranController::class, 'showKehadiran'])->name('admin.kehadiran.show');
        Route::get('kehadiran/{id}/detail/{tanggal}', [RekapKehadiranController::class, 'detailKehadiran'])->name('admin.kehadiran.detail');
        Route::put('kehadiran/absensi/{absensiId}', [RekapKehadiranController::class, 'updateAbsensi'])->name('admin.kehadiran.update');

        Route::get('rekap-absensi', [RekapKehadiranController::class, 'rekap'])->name('admin.rekap-absensi.index');
        Route::get('rekap-absensi/{id}', [RekapKehadiranController::class, 'showRekap'])->name('admin.rekap-absensi.show');

        Route::get('rekap-absensi/{id}/export', [RekapKehadiranController::class, 'exportPDF'])->name('admin.rekap-absensi.export');
        Route::get('rekap-absensi/{id}/export-excel', [RekapKehadiranController::class, 'exportExcel'])->name('admin.rekap-absensi.export-excel');

        Route::resource('hari-libur', HariLiburController::class)->names('admin.hari-libur');
    });

// ── Portal Siswa ──────────────────────────────────────────────────────────────
Route::prefix('siswa')->name('siswa.')->group(function () {
    Route::get('/', function () {
        return redirect()->route('siswa.dashboard');
    });
    Route::get('login', [SiswaLoginController::class, 'showLoginForm'])->name('login');
    Route::post('login', [SiswaLoginController::class, 'login']);

    Route::middleware('isSiswa')->group(function () {
        Route::post('logout', [SiswaLoginController::class, 'logout'])->name('logout');
        Route::get('dashboard', [SiswaDashboardController::class, 'index'])->name('dashboard');
        Route::get('scan', [SiswaScanController::class, 'scanPage'])->name('scan');
        Route::post('scan', [SiswaScanController::class, 'processQr'])->name('scan.process');
    });
});
