<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\PermainanController;
use App\Http\Controllers\PerlengkapanController;
use App\Http\Controllers\PeringkatController;
use App\Http\Controllers\PanduanController;
use App\Http\Controllers\PengaturanController;
use App\Http\Controllers\SkorController;
use App\Http\Controllers\Admin\AdminSoalController;
use App\Http\Controllers\Admin\AdminPemainController;

/*
|--------------------------------------------------------------------------
| Halaman publik (tamu, user, admin)
|--------------------------------------------------------------------------
*/
Route::get('/', [BerandaController::class, 'index'])->name('beranda');
Route::get('/panduan', [PanduanController::class, 'index'])->name('panduan');
Route::get('/peringkat', [PeringkatController::class, 'index'])->name('peringkat');

/*
|--------------------------------------------------------------------------
| Khusus tamu (middleware "guest"): login (admin & siswa) dan daftar siswa
|--------------------------------------------------------------------------
*/
Route::middleware('guest')->group(function () {
    Route::get('/masuk', [AuthController::class, 'formMasuk'])->name('masuk');
    Route::post('/masuk', [AuthController::class, 'masuk'])->name('masuk.proses');
    Route::get('/daftar', [AuthController::class, 'formDaftar'])->name('daftar');
    Route::post('/daftar', [AuthController::class, 'daftar'])->name('daftar.proses');
});

/*
|--------------------------------------------------------------------------
| Khusus yang sudah login (middleware "auth"): user & admin
|--------------------------------------------------------------------------
*/
Route::redirect('/admin/masuk', '/masuk'); // alamat lama, kini digabung ke satu halaman masuk

Route::middleware('auth')->group(function () {
    Route::post('/keluar', [AuthController::class, 'keluar'])->name('keluar');

    Route::get('/main', [PermainanController::class, 'index'])->name('main');
    Route::post('/skor', [SkorController::class, 'store'])->name('skor.simpan');

    Route::get('/perlengkapan', [PerlengkapanController::class, 'index'])->name('perlengkapan');

    Route::get('/pengaturan', [PengaturanController::class, 'index'])->name('pengaturan');
    Route::put('/pengaturan/profil', [PengaturanController::class, 'updateProfil'])->name('profil.update');
    Route::delete('/pengaturan/akun', [PengaturanController::class, 'hapusAkun'])->name('akun.hapus');
});

/*
|--------------------------------------------------------------------------
| Khusus admin (middleware "auth" + "admin")
|--------------------------------------------------------------------------
*/
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::resource('soal', AdminSoalController::class); // index, create, store, show, edit, update, destroy

    Route::get('pemain', [AdminPemainController::class, 'index'])->name('pemain.index');
    Route::delete('pemain/{user}', [AdminPemainController::class, 'destroy'])->name('pemain.destroy');
});
