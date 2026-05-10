<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PeminjamController;
use App\Http\Controllers\RuangController;
use App\Http\Controllers\PeralatanController;
use App\Http\Controllers\PeminjamanController;

Route::get('/', function () {
    return redirect()->route('peminjaman.index');
});

Route::resource('peminjam', PeminjamController::class);
Route::resource('ruang', RuangController::class);
Route::resource('peralatan', PeralatanController::class);
Route::resource('peminjaman', PeminjamanController::class);

// Export PDF
Route::get('/laporan/pdf', [PeminjamanController::class, 'exportPdf'])->name('laporan.pdf');
