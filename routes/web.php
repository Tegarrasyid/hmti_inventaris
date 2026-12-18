
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// Admin Controllers
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\BarangController;
use App\Http\Controllers\Admin\PeminjamanController;
use App\Http\Controllers\Admin\PengembalianController;
use App\Http\Controllers\Admin\ArsipBarangController;
use App\Http\Controllers\Admin\AnggotaController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\NotifikasiController as AdminNotifikasiController;

// User Controllers
use App\Http\Controllers\User\DashboardController as UserDashboardController;
use App\Http\Controllers\User\BarangController as UserBarangController;
use App\Http\Controllers\User\PeminjamanController as UserPeminjamanController;
use App\Http\Controllers\User\PengembalianController as UserPengembalianController;
use App\Http\Controllers\User\NotifikasiController as UserNotifikasiController;
use App\Http\Controllers\User\ProfilController;


// ======================================================
// HALAMAN PUBLIK
// ======================================================

// Halaman utama
Route::get('/', [UserDashboardController::class, 'index'])
    ->name('home');

// Daftar barang (bisa diakses tanpa login)
Route::get('/barang', [UserBarangController::class, 'index'])
    ->name('user.barang.index');

// Detail barang (bisa diakses tanpa login)
Route::get('/barang/{id}', [UserBarangController::class, 'show'])
    ->name('user.barang.show');


// ======================================================
// AUTENTIKASI PENGUNJUNG (BELUM LOGIN)
// ======================================================

Route::middleware('guest')->group(function () {

    // Login
    Route::get('/login', [AuthController::class, 'showLogin'])
        ->name('login');

    Route::post('/login', [AuthController::class, 'login'])
        ->name('login.process');

    // Registrasi
    Route::get('/register', [AuthController::class, 'showRegister'])
        ->name('register');

    Route::post('/register', [AuthController::class, 'register'])
        ->name('register.process');

    // Lupa Password
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])
        ->name('password.request');

    Route::post('/forgot-password', [AuthController::class, 'sendResetLink'])
        ->name('password.email');

    // Reset Password
    Route::get('/reset-password/{token}', [AuthController::class, 'showResetPassword'])
        ->name('password.reset');

    Route::post('/reset-password', [AuthController::class, 'resetPassword'])
        ->name('password.update');
});


// ======================================================
// ROUTE SEMUA PENGGUNA YANG SUDAH LOGIN
// ======================================================

Route::middleware('auth')->group(function () {

    // Pengalihan dashboard berdasarkan role
    Route::get('/dashboard', function () {

        if (auth()->user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if (auth()->user()->role === 'user') {
            return redirect()->route('user.dashboard');
        }

        abort(403, 'Role akun tidak valid.');

    })->name('dashboard');

    // Logout
    Route::post('/logout', [AuthController::class, 'logout'])
        ->name('logout');
});


// ======================================================
// ROUTE KHUSUS ADMIN
// ======================================================

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'admin'])
    ->group(function () {

        // DASHBOARD ADMIN
        Route::get('/dashboard', [DashboardController::class, 'index'])
            ->name('dashboard');


        // MANAJEMEN KATEGORI
        Route::resource('kategori', KategoriController::class)
            ->except(['show']);


        // MANAJEMEN BARANG
        Route::resource('barang', BarangController::class);


        // ARSIP BARANG
        Route::get('/arsip-barang', [ArsipBarangController::class, 'index'])
            ->name('arsip-barang.index');

        Route::get('/arsip-barang/{id}', [ArsipBarangController::class, 'show'])
            ->name('arsip-barang.show');

        Route::post('/arsip-barang/{id}/pulihkan', [ArsipBarangController::class, 'restore'])
            ->name('arsip-barang.restore');

        Route::delete('/arsip-barang/{id}/hapus-permanen', [ArsipBarangController::class, 'destroy'])
            ->name('arsip-barang.destroy');


        // MANAJEMEN PEMINJAMAN
        Route::get('/peminjaman', [PeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show'])
            ->name('peminjaman.show');

        Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'approve'])
            ->name('peminjaman.approve');

        Route::post('/peminjaman/{id}/tolak', [PeminjamanController::class, 'reject'])
            ->name('peminjaman.reject');


        // MANAJEMEN PENGEMBALIAN
        Route::get('/pengembalian', [PengembalianController::class, 'index'])
            ->name('pengembalian.index');

        Route::get('/pengembalian/{id}', [PengembalianController::class, 'show'])
            ->name('pengembalian.show');

        Route::put('/pengembalian/{id}/pemeriksaan', [PengembalianController::class, 'update'])
            ->name('pengembalian.update');

        Route::post('/pengembalian/{id}/konfirmasi', [PengembalianController::class, 'confirm'])
            ->name('pengembalian.confirm');


        // MANAJEMEN ANGGOTA
        Route::get('/anggota', [AnggotaController::class, 'index'])
            ->name('anggota.index');

        Route::get('/anggota/tambah', [AnggotaController::class, 'create'])
            ->name('anggota.create');

        Route::post('/anggota', [AnggotaController::class, 'store'])
            ->name('anggota.store');

        Route::get('/anggota/{id}/edit', [AnggotaController::class, 'edit'])
            ->name('anggota.edit');

        Route::put('/anggota/{id}', [AnggotaController::class, 'update'])
            ->name('anggota.update');

        Route::put('/anggota/{id}/reset-password', [AnggotaController::class, 'resetPassword'])
            ->name('anggota.reset-password');

        Route::put('/anggota/{id}/status', [AnggotaController::class, 'toggleStatus'])
            ->name('anggota.toggle-status');

        Route::delete('/anggota/{id}', [AnggotaController::class, 'destroy'])
            ->name('anggota.destroy');


        // MANAJEMEN ADMIN
        Route::get('/admin', [AdminController::class, 'index'])
            ->name('admin.index');

        Route::get('/admin/tambah', [AdminController::class, 'create'])
            ->name('admin.create');

        Route::post('/admin', [AdminController::class, 'store'])
            ->name('admin.store');

        Route::get('/admin/{id}/edit', [AdminController::class, 'edit'])
            ->name('admin.edit');

        Route::put('/admin/{id}', [AdminController::class, 'update'])
            ->name('admin.update');

        Route::put('/admin/{id}/reset-password', [AdminController::class, 'resetPassword'])
            ->name('admin.reset-password');

        Route::put('/admin/{id}/status', [AdminController::class, 'toggleStatus'])
            ->name('admin.toggle-status');

        Route::delete('/admin/{id}', [AdminController::class, 'destroy'])
            ->name('admin.destroy');


        // LAPORAN
        Route::get('/laporan', [LaporanController::class, 'index'])
            ->name('laporan.index');

        Route::get('/laporan/export', [LaporanController::class, 'export'])
            ->name('laporan.export');


        // NOTIFIKASI ADMIN
        Route::get('/notifikasi', [AdminNotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::post('/notifikasi/{id}/baca', [AdminNotifikasiController::class, 'read'])
            ->name('notifikasi.read');

        Route::post('/notifikasi/baca-semua', [AdminNotifikasiController::class, 'readAll'])
            ->name('notifikasi.read-all');

    });


// ======================================================
// ROUTE KHUSUS USER / ANGGOTA
// ======================================================

Route::middleware(['auth', 'user'])
    ->prefix('user')
    ->name('user.')
    ->group(function () {

        // DASHBOARD USER
        Route::get('/dashboard', [UserDashboardController::class, 'index'])
            ->name('dashboard');


        // PEMINJAMAN

        // Riwayat peminjaman
        Route::get('/peminjaman', [UserPeminjamanController::class, 'index'])
            ->name('peminjaman.index');

        // Form pengajuan peminjaman
        Route::get('/peminjaman/create', [UserPeminjamanController::class, 'create'])
            ->name('peminjaman.create');

        // Simpan pengajuan peminjaman
        Route::post('/peminjaman', [UserPeminjamanController::class, 'store'])
            ->name('peminjaman.store');

        // Detail status peminjaman
        Route::get('/peminjaman/{id}', [UserPeminjamanController::class, 'show'])
            ->name('peminjaman.show');


        // PENGEMBALIAN

        // Form pengajuan pengembalian
        Route::get('/pengembalian/{peminjamanId}/create', [UserPengembalianController::class, 'create'])
            ->name('pengembalian.create');

        // Simpan pengajuan pengembalian
        Route::post('/pengembalian/{peminjamanId}', [UserPengembalianController::class, 'store'])
            ->name('pengembalian.store');


        // NOTIFIKASI USER
        Route::get('/notifikasi', [UserNotifikasiController::class, 'index'])
            ->name('notifikasi.index');

        Route::post('/notifikasi/{id}/baca', [UserNotifikasiController::class, 'read'])
            ->name('notifikasi.read');

        Route::post('/notifikasi/baca-semua', [UserNotifikasiController::class, 'readAll'])
            ->name('notifikasi.read-all');


        // PROFIL ANGGOTA
        Route::get('/profil', [ProfilController::class, 'index'])
            ->name('profil.index');

        Route::put('/profil', [ProfilController::class, 'update'])
            ->name('profil.update');

        Route::put('/profil/password', [ProfilController::class, 'updatePassword'])
            ->name('profil.update-password');

    });
