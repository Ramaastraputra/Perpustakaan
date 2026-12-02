<?php

use App\Http\Controllers\AdminBookController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoanController;
use App\Http\Controllers\RegisterController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReservationController;
use App\Http\Controllers\ReadingController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\KartuController;

Route::get('/', fn() => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/registrasi', [RegisterController::class, 'show'])->name('register');
Route::post('/registrasi', [RegisterController::class, 'store'])->name('register.store');

// Area anggota
Route::middleware('single.session')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/katalog', [BookController::class, 'index'])->name('katalog');

    Route::post('/pinjam/{book}', [LoanController::class, 'store'])->name('pinjam');
    Route::get('/peminjaman', [LoanController::class, 'index'])->name('peminjaman');
    Route::get('/peminjaman/riwayat.csv', [LoanController::class, 'export'])->name('peminjaman.export');
    Route::post('/kembalikan/{loan}', [LoanController::class, 'kembalikan'])->name('kembalikan');

    Route::post('/perpanjang/{loan}', [LoanController::class, 'perpanjang'])->name('perpanjang');
    Route::post('/reservasi/{book}', [ReservationController::class, 'store'])->name('reservasi');
    Route::delete('/reservasi/{book}', [ReservationController::class, 'destroy'])->name('reservasi.batal');

    Route::get('/sesi-membaca', [ReadingController::class, 'index'])->name('sesi');
    Route::post('/sesi-membaca/mulai/{loan}', [ReadingController::class, 'start'])->name('sesi.mulai');
    Route::post('/sesi-membaca/jeda', [ReadingController::class, 'toggle'])->name('sesi.jeda');
    Route::post('/sesi-membaca/akhiri', [ReadingController::class, 'finish'])->name('sesi.akhiri');
    Route::post('/sesi-membaca/progres/{loan}', [ReadingController::class, 'progress'])->name('sesi.progres');
    Route::post('/sesi-membaca/suasana', [ReadingController::class, 'ambient'])->name('sesi.suasana');
    Route::post('/sesi-membaca/catatan/{loan}', [ReadingController::class, 'note'])->name('sesi.catatan');

    Route::get('/prestasi', [PrestasiController::class, 'index'])->name('prestasi');
    Route::post('/prestasi/misi/{key}/klaim', [PrestasiController::class, 'claim'])->name('prestasi.klaim');
    Route::post('/prestasi/tukar/{reward}', [PrestasiController::class, 'redeem'])->name('prestasi.tukar');

    Route::post('/ganti-peran', [AuthController::class, 'switchRole'])->name('ganti.peran');

    Route::get('/kartu-anggota', [KartuController::class, 'index'])->name('kartu');
    Route::post('/kartu-anggota/token', [KartuController::class, 'refreshToken'])->name('kartu.token');
    Route::post('/kartu-anggota/bekukan', [KartuController::class, 'freeze'])->name('kartu.bekukan');
    Route::post('/kartu-anggota/profil', [KartuController::class, 'updateProfile'])->name('kartu.profil');
});

// Area pustakawan
Route::middleware(['single.session', 'staff'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminController::class, 'dashboard'])->name('dashboard');
    Route::get('/anggota', [AdminController::class, 'anggota'])->name('anggota');
    Route::get('/peminjaman', [AdminController::class, 'peminjaman'])->name('peminjaman');
    Route::post('/peminjaman/{loan}/kembali', [AdminController::class, 'kembali'])->name('kembali');

    Route::resource('buku', AdminBookController::class)->except('show')->parameters(['buku' => 'book']);

    Route::post('/anggota', [PrestasiController::class, 'storeMember'])->name('anggota.store');
    Route::put('/anggota/{user}', [PrestasiController::class, 'updateMember'])->name('anggota.update');
    Route::delete('/anggota/{user}', [PrestasiController::class, 'destroyMember'])->name('anggota.destroy');
    Route::post('/sinkron', [PrestasiController::class, 'sync'])->name('sinkron');

    Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi');
    Route::post('/verifikasi/{user}/bekukan', [VerifikasiController::class, 'toggleFreeze'])->name('verifikasi.bekukan');
    Route::post('/verifikasi/{user}/pinjamkan', [VerifikasiController::class, 'lend'])->name('verifikasi.pinjamkan');
});