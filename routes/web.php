<?php

use App\Http\Controllers\Admin\BerandaController as AdminBeranda;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\MidtransController;
use App\Http\Controllers\Owner\BerandaController as OwnerBeranda;
use App\Http\Controllers\PembatalanController;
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

// Webhook Midtrans (tanpa CSRF)
Route::post('/midtrans/notifikasi', [MidtransController::class, 'notifikasi'])
    ->withoutMiddleware([ValidateCsrfToken::class])
    ->name('midtrans.notifikasi');

// Login (Admin & Owner)
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Admin (wajib login sebagai admin). Halaman pengajuan menyusul di tahap berikutnya.
Route::middleware(['auth', EnsureRole::class . ':admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminBeranda::class, 'index'])->name('beranda');
});

// Owner (wajib login sebagai owner). Halaman laporan menyusul di tahap berikutnya.
Route::middleware(['auth', EnsureRole::class . ':owner'])->prefix('owner')->name('owner.')->group(function () {
    Route::get('/', [OwnerBeranda::class, 'index'])->name('beranda');
});