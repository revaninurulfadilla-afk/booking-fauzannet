<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Services\BookingRules;
use App\Services\MidtransService;
use Illuminate\Http\Request;

class StatusController extends Controller
{
    /** Halaman Cek Status Booking (hanya form pencarian). */
    public function form()
    {
        return view('status.index', ['booking' => null]);
    }

    /** Tombol "Cari": cocokkan kode booking + nomor WhatsApp. */
    public function verifikasi(Request $request)
    {
        $data = $request->validate([
            'kode_booking' => 'required|string|max:30',
            'no_hp' => 'required|string|max:20',
        ], [
            'kode_booking.required' => 'Kode booking wajib diisi.',
            'no_hp.required' => 'Nomor WhatsApp wajib diisi.',
        ]);

        $kode = strtoupper(trim($data['kode_booking']));
        $hp = preg_replace('/\D/', '', $data['no_hp']);

        $booking = Booking::with('pelanggan')->where('kode_booking', $kode)->first();

        if (!$booking || $booking->pelanggan->no_hp !== $hp) {
            return back()->withInput()->withErrors([
                'kode_booking' => 'Data booking tidak ditemukan. Periksa kembali kode booking dan nomor WhatsApp Anda.',
            ]);
        }

        session(['terverifikasi_booking' => $kode]);
        return redirect()->route('status.show', $kode);
    }

    /** Menampilkan detail booking + tombol ubah jadwal / batalkan + status pengajuan. */
    public function show(string $kode)
    {
        if (session('terverifikasi_booking') !== $kode) {
            return redirect()->route('status.form');
        }

        $booking = Booking::with(['kategori', 'pc', 'pelanggan'])->where('kode_booking', $kode)->firstOrFail();

        // Booking yang masih menunggu bayar: cek ke Midtrans (kalau sudah dibayar, otomatis aktif)
        if ($booking->status === 'menunggu_pembayaran' && MidtransService::apakahDiatur()) {
            try {
                if ($d = MidtransService::ambilStatus($booking->kode_booking)) {
                    MidtransService::terapkan($booking, $d);
                    $booking->refresh();
                }
            } catch (\Throwable $e) {
                report($e);
            }
        }

        // Pastikan booking yang sudah aktif punya voucher + password
        MidtransService::pastikanVoucher($booking);
        $voucher = $booking->voucherAktif();
        $pengajuan = $booking->pengajuanTerakhir();
        $pengajuan?->load('pcBaru', 'refund');
        $aturan = $booking->bisaDibatalkan() ? BookingRules::aturanPembatalan($booking) : null;
        $snapToken = $booking->bisaLanjutBayar() ? $booking->pembayaran()->latest('id')->value('snap_token') : null;

        return view('status.index', [
            'booking' => $booking,
            'voucher' => $voucher,
            'pengajuan' => $pengajuan,
            'aturan' => $aturan,
            'snapToken' => $snapToken,
            'snapJsUrl' => MidtransService::snapJsUrl(),
            'clientKey' => config('midtrans.client_key'),
        ]);
    }
}