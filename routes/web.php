<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Dokter;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/login');

Route::middleware('guest:admin,dokter')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])->name('login');
    Route::post('/login', [LoginController::class, 'store']);
});
Route::post('/logout', [LoginController::class, 'destroy'])->name('logout');

Route::middleware('auth:admin')->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');

    Route::get('pasien/export', [Admin\ExportController::class, 'pasien'])->name('pasien.export');
    Route::resource('pasien', Admin\PasienController::class)->parameters(['pasien' => 'pasien']);
    Route::get('kunjungan', [Admin\KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('kunjungan/{catatan}/export', [Admin\ExportController::class, 'detailKunjungan'])->name('kunjungan.export-detail');
    Route::get('kunjungan/{catatan}', [Admin\KunjunganController::class, 'show'])->name('kunjungan.show');
    Route::get('kunjungan/{catatan}/pembayaran', [Admin\KunjunganController::class, 'edit'])->name('kunjungan.edit');
    Route::post('catatan/{catatan}/biaya', [Admin\RekamMedisController::class, 'simpanBiaya'])->name('rekam-medis.biaya');

    Route::get('keuangan', [Admin\KeuanganController::class, 'index'])->name('keuangan.index');
    Route::get('keuangan/export', [Admin\ExportController::class, 'keuangan'])->name('keuangan.export');

    Route::resource('jadwal', Admin\JadwalController::class)->except(['show', 'create', 'edit']);
});

Route::middleware('auth:dokter')->prefix('perawat')->name('dokter.')->group(function () {
    Route::get('/', [Dokter\DashboardController::class, 'index'])->name('dashboard');
    Route::get('pasien', [Dokter\PasienController::class, 'index'])->name('pasien.index');
    Route::get('pasien/{pasien}/riwayat', [Dokter\PasienController::class, 'riwayat'])->name('pasien.riwayat');
    Route::get('jadwal', [Dokter\JadwalController::class, 'index'])->name('jadwal.index');
    Route::get('kunjungan', [Dokter\KunjunganController::class, 'index'])->name('kunjungan.index');
    Route::get('kunjungan/{catatan}', [Dokter\KunjunganController::class, 'show'])->name('kunjungan.show');

    Route::get('pasien/{pasien}/rekam-medis/create', [Dokter\RekamMedisController::class, 'create'])->name('rekam-medis.create');
    Route::post('pasien/{pasien}/rekam-medis', [Dokter\RekamMedisController::class, 'store'])->name('rekam-medis.store');
    Route::get('catatan/{catatan}/edit', [Dokter\RekamMedisController::class, 'edit'])->name('rekam-medis.edit');
    Route::put('catatan/{catatan}', [Dokter\RekamMedisController::class, 'update'])->name('rekam-medis.update');
});
