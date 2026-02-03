<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\KebijakanDendaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing');
});

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('/anggota', AnggotaController::class);
    Route::resource('/buku', BukuController::class);
    Route::patch('/buku/{buku}/stok', [BukuController::class, 'updateStok'])->name('buku.update-stok');
    Route::resource('/kategori', KategoriController::class);
    Route::resource('/peminjaman', PeminjamanController::class);
    Route::resource('/denda', DendaController::class);
    Route::resource('/kebijakan_denda', KebijakanDendaController::class);
    Route::get('/denda/pembayaran/{peminjaman_id}', [DendaController::class, 'pembayaran'])->name('denda.pembayaran');
    Route::post('/peminjaman/{id}/return', [PeminjamanController::class, 'returnBook'])->name('peminjaman.return');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::resource('/laporan', LaporanController::class);
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
