<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\PeminjamController;
use Illuminate\Support\Facades\Route;
use App\Http\Middleware\Auth;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ADMIN
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/admin/dashboard', [AdminController::class, 'index'])->name('admin.dashboard');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.kelola_user');

    //CRUD ALAT
    Route::get('/admin/alat', [AdminController::class, 'alat'])->name('admin.alat');
    Route::post('/admin/alat/store', [AdminController::class, 'storeAlat'])->name('admin.alat.store');
    Route::put('/admin/alat/{id}', [AdminController::class, 'update'])->name('admin.alat.update');
    Route::delete('/admin/alat/{id}', [AdminController::class, 'destroy'])->name('admin.alat.destroy');

    Route::get('/admin/peminjaman', [AdminController::class, 'peminjaman'])->name('admin.peminjaman');
    
    Route::get('/admin/pengembalian', [AdminController::class, 'pengembalian'])->name('admin.pengembalian');
});

// PETUGAS
Route::middleware(['auth', 'role:petugas'])->group(function () {
    Route::get('/petugas/dashboard', [PetugasController::class, 'index'])->name('petugas.dashboard');

    //Menyetujui Peminjaman
    Route::get('/petugas/menyetujui_peminjaman', [PetugasController::class, 'menyetujuiPeminjaman'])->name('petugas.menyetujui_pinjam');
    Route::patch('/petugas/peminjaman/{id}/update', [PetugasController::class, 'updateStatus'])->name('petugas.peminjaman.update');

    Route::get('/petugas/menyetujui_pengembalian', [PetugasController::class, 'menyetujuiPengembalian'])->name('petugas.menyetujui_kembali');
    Route::get('/petugas/laporan', [PetugasController::class, 'cetakLaporan'])->name('petugas.laporan');
});

// PEMINJAM
Route::middleware(['auth', 'role:peminjam'])->group(function () {
    Route::get('/peminjam/dashboard', [PeminjamController::class, 'index'])->name('peminjam.dashboard');

    //Peminjaman Alat
    Route::get('/peminjam/ajukan/{id}', [PeminjamController::class, 'ajukanPeminjaman'])->name('peminjam.ajukan');
    Route::post('/peminjam/pengajuan/store', [PeminjamController::class, 'storePeminjaman'])->name('peminjam.pengajuan.store');

    Route::get('/peminjam/pengembalian', [PeminjamController::class, 'kembali'])->name('peminjam.kembali');
});

require __DIR__.'/auth.php';

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});