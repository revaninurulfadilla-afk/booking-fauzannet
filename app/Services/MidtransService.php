<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\Voucher;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

/**
 * Penghubung ke Midtrans Snap (tanpa paket tambahan, cukup Http bawaan Laravel).
 */
class MidtransService
{
    public static function apakahDiatur(): bool
    {
        return filled(config('midtrans.server_key')) && filled(config('midtrans.client_key'));
    }

    public static function snapJsUrl(): string
    {
        return config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js';
    }

    private static function snapApi(): string
    {
        return config('midtrans.is_production')
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions';
    }

    private static function coreApi(): string
    {
        return config('midtrans.is_production')
            ? 'https://api.midtrans.com/v2'
            : 'https://api.sandbox.midtrans.com/v2';
    }

    /** Membuat token Snap untuk sebuah booking. Order ID = kode booking. */
    public static function buatTokenSnap(Booking $booking): string
    {
        $booking->loadMissing('pelanggan', 'kategori');

        $payload = [
            'transaction_details' => [
                'order_id' => $booking->kode_booking,
                'gross_amount' => (int) $booking->total_bayar,
            ],
            'item_details' => [[
                'id' => 'KAT-' . $booking->kategori_layanan_id,
                'price' => (int) $booking->total_bayar,
                'quantity' => 1,
                'name' => Str::limit($booking->kategori->nama . ' ' . $booking->durasi_jam . ' jam', 50, ''),
            ]],
            'customer_details' => [
                'first_name' => Str::limit($booking->pelanggan->nama, 40, ''),
                'email' => $booking->pelanggan->email,
                'phone' => $booking->pelanggan->no_hp,
            ],
            'expiry' => [
                'unit' => 'minutes',
                'duration' => (int) config('midtrans.menit_kedaluwarsa', 15),
            ],
        ];

        $res = Http::withBasicAuth(config('midtrans.server_key'), '')
            ->acceptJson()->asJson()->timeout(20)
            ->post(self::snapApi(), $payload);

        if (!$res->successful() || !$res->json('token')) {
            $pesan = $res->json('error_messages.0') ?? $res->json('status_message') ?? ('HTTP ' . $res->status());
            throw new \RuntimeException($pesan);
        }
        return $res->json('token');
    }

    /** Menanyakan status transaksi langsung ke Midtrans (tidak perlu webhook). */
    public static function ambilStatus(string $orderId): ?array
    {
        $res = Http::withBasicAuth(config('midtrans.server_key'), '')
            ->acceptJson()->timeout(20)
            ->get(self::coreApi() . '/' . urlencode($orderId) . '/status');

        $data = $res->json();
        if (!is_array($data) || ($data['status_code'] ?? '') === '404') {
            return null; // transaksi belum dibuat (popup ditutup sebelum memilih metode)
        }
        return $data;
    }

    /** Menerapkan hasil dari Midtrans (status API / webhook) ke booking. Aman dipanggil berulang. */
    public static function terapkan(Booking $booking, array $d): void
    {
        $ts = $d['transaction_status'] ?? '';
        $fraud = $d['fraud_status'] ?? 'accept';
        $pembayaran = $booking->pembayaran()->latest('id')->first();
        if (!$pembayaran) {
            return;
        }

        $berhasil = $ts === 'settlement' || ($ts === 'capture' && $fraud === 'accept');

        DB::transaction(function () use ($booking, $pembayaran, $d, $ts, $berhasil) {
            $booking->refresh();

            if ($berhasil) {
                $pembayaran->update([
                    'status' => 'berhasil',
                    'metode' => $d['payment_type'] ?? 'Midtrans',
                    'referensi' => $d['transaction_id'] ?? $pembayaran->referensi,
                    'dibayar_at' => now(),
                ]);
                if ($booking->status === 'menunggu_pembayaran') {
                    $booking->update(['status' => 'aktif']);
                    self::pastikanVoucher($booking);
                }
                return;
            }

            if ($ts === 'pending') {
                $pembayaran->update(['status' => 'menunggu', 'metode' => $d['payment_type'] ?? $pembayaran->metode]);
                return;
            }

            if (in_array($ts, ['deny', 'cancel', 'expire', 'failure'], true)) {
                $pembayaran->update(['status' => $ts === 'expire' ? 'kedaluwarsa' : 'gagal']);
                if ($booking->status === 'menunggu_pembayaran') {
                    $booking->update(['status' => 'kedaluwarsa']);
                }
            }
        });
    }

    /**
     * Pastikan booking yang sudah aktif punya voucher lengkap (kode + password).
     * - Belum punya voucher sama sekali -> dibuatkan.
     * - Voucher aktif tapi belum ada password -> password dilengkapi.
     */
    public static function pastikanVoucher(\App\Models\Booking $booking): void
    {
        if ($booking->status !== 'aktif') {
            return;
        }

        $voucher = $booking->vouchers()->latest('id')->first();

        if (!$voucher) {
            Voucher::create([
                'booking_id' => $booking->id,
                'kode' => self::kodeVoucher(),
                'password' => self::passwordVoucher(),
                'berlaku_mulai' => $booking->mulai_at,
                'berlaku_sampai' => $booking->selesai_at,
                'status' => 'aktif',
            ]);
        } elseif ($voucher->status === 'aktif' && !$voucher->password) {
            $voucher->update(['password' => self::passwordVoucher()]);
        }
    }

    public static function passwordVoucher(): string
    {
        return str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
    }

    public static function kodeVoucher(): string
    {
        do {
            $kode = 'VCR-FZN-' . str_pad((string) random_int(0, 9999), 4, '0', STR_PAD_LEFT);
        } while (Voucher::where('kode', $kode)->exists());
        return $kode;
    }
}