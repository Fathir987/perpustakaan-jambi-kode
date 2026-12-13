<?php
use App\Http\Controllers\{AuthController, HalamanController, MasterController, TransaksiController};
use Illuminate\Support\Facades\Route;

Route::middleware('guest')->group(function () {
    Route::view('/login', 'auth.login')->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', [HalamanController::class, 'dashboard'])->name('dashboard');
    Route::get('/laporan', [HalamanController::class, 'laporan'])->name('laporan');
    Route::get('/profil', [HalamanController::class, 'profil'])->name('profil');
    Route::put('/profil', [HalamanController::class, 'simpanProfil']);

    Route::get('/peminjaman', [TransaksiController::class, 'index'])->name('peminjaman.index');
    Route::get('/peminjaman/tambah', [TransaksiController::class, 'create'])->name('peminjaman.create');
    Route::post('/peminjaman', [TransaksiController::class, 'store'])->name('peminjaman.store');
    Route::get('/peminjaman/{peminjaman}', [TransaksiController::class, 'show'])->name('peminjaman.show');
    Route::post('/peminjaman/{peminjaman}/kembali', [TransaksiController::class, 'kembalikan'])->name('peminjaman.kembali');
    Route::get('/pengembalian', [TransaksiController::class, 'pengembalian'])->name('pengembalian');

    // Satu controller untuk buku, kategori, anggota, dan pengguna
    Route::prefix('{modul}')->whereIn('modul', ['buku', 'kategori', 'anggota', 'pengguna'])
        ->controller(MasterController::class)->group(function () {
            Route::get('/', 'index')->name('master.index');
            Route::get('/tambah', 'form')->name('master.create');
            Route::post('/', 'simpan')->name('master.store');
            Route::get('/{id}/edit', 'form')->name('master.edit');
            Route::put('/{id}', 'simpan')->name('master.update');
            Route::delete('/{id}', 'hapus')->name('master.destroy');
        });
});
