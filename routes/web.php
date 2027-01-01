<?php

use App\Http\Controllers\Admin\BerandaController as AdminBeranda;
use App\Http\Controllers\Admin\PengajuanController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\DataBookingController;
use App\Http\Controllers\Admin\KategoriController;
use App\Http\Controllers\Admin\StatusPcController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Owner\BerandaController as OwnerBeranda;
use App\Http\Controllers\Owner\LaporanController;
use App\Http\Controllers\PembatalanController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\StatusController;
use App\Http\Middleware\EnsureRole;
use Illuminate\Foundation\Http\Middleware\ValidateCsrfToken;
use Illuminate\Support\Facades\Route;

Route::redirect('/', '/booking');

// Booking PC
Route::get('/booking', [BookingController::class, 'index'])->name('booking.index');
Route::get('/booking/pc-tersedia', [BookingController::class, 'pcTersedia'])->name('booking.pc');
Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
Route::post('/booking/{kode}/konfirmasi', [BookingController::class, 'konfirmasi'])->name('booking.konfirmasi');
Route::get('/booking/sukses/{kode}', [BookingController::class, 'sukses'])->name('booking.sukses');

// Cek status booking + pembatalan / pindah jadwal
Route::get('/cek-status', [StatusController::class, 'form'])->name('status.form');
Route::post('/cek-status', [StatusController::class, 'verifikasi'])->name('status.verifikasi');
Route::get('/cek-status/{kode}', [StatusController::class, 'show'])->name('status.show');
Route::post('/cek-status/{kode}/pengajuan', [PembatalanController::class, 'store'])->name('pengajuan.store');

// Member (masuk dengan ID member / No HP + password)
Route::post('/member/verifikasi', [MemberController::class, 'verifikasi'])->name('member.verifikasi');
Route::post('/member/masuk', [MemberController::class, 'masuk'])->name('member.masuk');
Route::post('/member/keluar', [MemberController::class, 'keluar'])->name('member.keluar');

// Webhook Midtrans (tanpa CSRF)
Route::post('/midtrans/notifikasi', [MidtransController::class, 'notifikasi'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->name('midtrans.notifikasi');

// Login (Admin & Owner)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Profil (admin & owner yang sudah login)
Route::middleware('auth')->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil');
    Route::post('/profil/nama', [ProfilController::class, 'ubahNama'])->name('profil.nama');
    Route::post('/profil/password', [ProfilController::class, 'ubahPassword'])->name('profil.password');
});

// Admin (wajib login sebagai admin)
Route::middleware(['auth', EnsureRole::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminBeranda::class, 'index'])->name('beranda');

    Route::get('/booking', [DataBookingController::class, 'index'])->name('booking.index');
    Route::get('/booking/{booking}', [DataBookingController::class, 'show'])->name('booking.show');
    Route::post('/booking/{booking}/selesai', [DataBookingController::class, 'selesai'])->name('booking.selesai');

    Route::get('/status-pc', [StatusPcController::class, 'index'])->name('pc.index');
    Route::post('/status-pc/{pc}', [StatusPcController::class, 'ubah'])->name('pc.status');

    Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori.index');
    Route::post('/kategori', [KategoriController::class, 'store'])->name('kategori.store');
    Route::post('/kategori/{kategori}', [KategoriController::class, 'update'])->name('kategori.update');

    Route::get('/pembatalan', [PengajuanController::class, 'pembatalan'])->name('pembatalan.index');
    Route::get('/pindah-jadwal', [PengajuanController::class, 'pindahJadwal'])->name('pindah.index');
    Route::get('/pengajuan/{pengajuan}', [PengajuanController::class, 'show'])->name('pengajuan.show');
    Route::post('/pengajuan/{pengajuan}/setujui', [PengajuanController::class, 'setujui'])->name('pengajuan.setujui');
    Route::post('/pengajuan/{pengajuan}/tolak', [PengajuanController::class, 'tolak'])->name('pengajuan.tolak');

    Route::get('/refund', [RefundController::class, 'index'])->name('refund.index');
    Route::post('/refund/{refund}/selesai', [RefundController::class, 'selesai'])->name('refund.selesai');
});

// Owner (wajib login sebagai owner)
Route::middleware(['auth', EnsureRole::class . ':owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerBeranda::class, 'index'])->name('beranda');
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan');
    Route::get('/laporan/unduh', [LaporanController::class, 'csv'])->name('laporan.csv');
    Route::get('/laporan/pdf', [LaporanController::class, 'pdf'])->name('laporan.pdf');
});