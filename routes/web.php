<?php

use App\Http\Controllers\AuthControlle;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use Illuminate\Support\Facades\Route;
use PgSql\Result;
use SebastianBergmann\CodeCoverage\Report\Html\Dashboard;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/berita',function () {
    return "ini halaman berita";
});

Route::get('/login', [AuthControlle::class, 'tampil_login'])->name('login');
Route::post('/login/submit', [AuthControlle::class, 'submit_login']);
Route::get('/register', [AuthControlle::class, 'tampil_register']);
Route::post('/register/submit', [AuthControlle::class, 'submit_register']);

Route::post('/logout', [AuthControlle::class, 'submit_logout'])->middleware('auth');
Route::get('/dashboard', [DashboardController::class, 'tampil_dashboard'])->middleware('auth');

Route::get('/mengelola_barang', [BarangController::class, 'mengelola_barang'])->middleware('auth');

Route::post('/mengelola_barang/tambah', [BarangController::class, 'tambah_barang'])->middleware('auth');
Route::get('/mengelola_barang/edit/{id}', [BarangController::class, 'edit_barang'])->middleware('auth');
Route::post('/mengelola_barang/update/{id}', [BarangController::class, 'update_barang'])->middleware('auth');
Route::post('/mengelola_barang/delete/{id}', [BarangController::class, 'delete_barang'])->middleware('auth');

Route::get('/peminjaman', [PeminjamanController::class, 'tampil_peminjaman'])->middleware('auth');

Route::post('/peminjaman/tambah', [PeminjamanController::class, 'tambah_peminjaman'])->middleware('auth');
Route::get('/peminjaman/edit/{id}', [PeminjamanController::class, 'edit_peminjaman'])->middleware('auth');
Route::post('/peminjaman/update/{id}', [PeminjamanController::class, 'update_peminjaman'])->middleware('auth');
Route::post('/peminjaman/delete/{id}', [PeminjamanController::class, 'delete_peminjaman'])->middleware('auth');


Route::get('/pengembalian', [PengembalianController::class, 'tampil_pengembalian'])->middleware('auth');
Route::post('/pengembalian/{id}/dikembalikan', [PengembalianController::class, 'kembalikan'])->middleware('auth');
Route::post('/pengembalian/delete/{id}', [PengembalianController::class, 'delete'])->middleware('auth');
Route::post('/peminjaman-barang/dikembalikan/{id}', [PengembalianController::class, 'kembalikan'])->name('peminjam.kembalikan');

Route::get('/cetak_laporan', [PengembalianController::class,'cetak'])->middleware('auth');

Route::get('/laporan', [LaporanController::class,'tampil_laporan'])->middleware('auth');