<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| e-JPICT KDN - Antara muka mod demonstrasi (tanpa pangkalan data)
|--------------------------------------------------------------------------
*/

Route::get('/', [SiteController::class, 'loginForm'])->name('login');
Route::post('/login', [SiteController::class, 'login'])->name('login.post');
Route::get('/logout', [SiteController::class, 'logout'])->name('logout');

Route::get('/dashboard', [SiteController::class, 'dashboard'])->name('dashboard');

// Modul pendaftaran kehadiran (pautan/QR mesyuarat)
Route::get('/kehadiran/daftar', [SiteController::class, 'daftarKehadiran'])->name('kehadiran.daftar');

// Modul sejarah kehadiran ahli
Route::get('/sejarah', [SiteController::class, 'sejarah'])->name('sejarah');

// Modul pengurusan mesyuarat
Route::get('/mesyuarat', [SiteController::class, 'mesyuaratIndex'])->name('mesyuarat.index');
Route::get('/mesyuarat/baharu', [SiteController::class, 'mesyuaratCreate'])->name('mesyuarat.create');
Route::get('/mesyuarat/{id}', [SiteController::class, 'mesyuaratShow'])->name('mesyuarat.show');

// Modul pengurusan ahli JPICT
Route::get('/ahli', [SiteController::class, 'ahliIndex'])->name('ahli.index');
Route::get('/ahli/baharu', [SiteController::class, 'ahliCreate'])->name('ahli.create');
Route::get('/ahli/parameter', [SiteController::class, 'ahliParameter'])->name('ahli.parameter');

// Modul laporan
Route::get('/laporan', [SiteController::class, 'laporanIndex'])->name('laporan.index');
Route::get('/laporan/cetak', [SiteController::class, 'laporanCetak'])->name('laporan.cetak');

// Pentadbiran sistem (Super Admin)
Route::get('/pentadbiran/pengguna', fn () => app(SiteController::class)->pentadbiran('pengguna'))->name('pentadbiran.pengguna');
Route::get('/pentadbiran/konfigurasi', fn () => app(SiteController::class)->pentadbiran('konfigurasi'))->name('pentadbiran.konfigurasi');
Route::get('/pentadbiran/audit', fn () => app(SiteController::class)->pentadbiran('audit'))->name('pentadbiran.audit');
