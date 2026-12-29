<?php

namespace App\Services;

use App\Models\AturanPembatalan;
use App\Models\Booking;
use App\Models\KategoriLayanan;
use App\Models\Pc;
use Carbon\Carbon;
use Illuminate\Support\Collection;

/**
 * Aturan bisnis booking: jadwal, ketersediaan PC, dan aturan pembatalan.
 */
class BookingRules
{
    /** Saldo minimum agar member dapat membuat Booking Member (Rp). */
    public const MIN_SALDO_MEMBER = 6000;

    public static function jadwal(string $tanggal, string $jam, int $durasi): array
    {
        $mulai = Carbon::createFromFormat('Y-m-d H:i', "$tanggal $jam");
        return [$mulai, $mulai->copy()->addHours($durasi)];
    }

    /** Prioritas min. 2 jam, Reguler min. 30 menit sebelum mulai; maksimal 14 hari ke depan. */
    public static function validasiWaktu(KategoriLayanan $kategori, Carbon $mulai): ?string
    {
        $menit = $kategori->isPrioritas() ? 120 : 30;
        if ($mulai->lt(now()->addMinutes($menit))) {
            return $kategori->isPrioritas()
                ? 'Booking Prioritas/Eksklusif minimal 2 jam sebelum jadwal mulai.'
                : 'Booking Reguler minimal 30 menit sebelum jadwal mulai.';
        }
        if ($mulai->gt(now()->addDays(14)->endOfDay())) {
            return 'Jadwal dapat dipilih maksimal 14 hari ke depan.';
        }
        return null;
    }

    public static function zona(KategoriLayanan $kategori): string
    {
        return $kategori->isPrioritas() ? 'VIP 300Mbps' : 'Reguler Arena';
    }

    /**
     * PC "tertahan" jika ada booking yang sudah aktif/diproses pada jadwal yang beririsan,
     * atau booking yang masih menunggu pembayaran dan belum kedaluwarsa.
     */
    public static function pcBentrok(int $pcId, Carbon $mulai, Carbon $selesai, ?int $kecualiBookingId = null): bool
    {
        $batas = now()->subMinutes((int) config('midtrans.menit_kedaluwarsa', 15) + 1);

        return Booking::where('pc_id', $pcId)
            ->where(function ($q) use ($batas) {
                $q->whereIn('status', ['aktif', 'diajukan_batal', 'pindah_jadwal'])
                  ->orWhere(fn ($q2) => $q2->where('status', 'menunggu_pembayaran')->where('created_at', '>=', $batas));
            })
            ->where('mulai_at', '<', $selesai)
            ->where('selesai_at', '>', $mulai)
            ->when($kecualiBookingId, fn ($q) => $q->where('id', '!=', $kecualiBookingId))
            ->exists();
    }

    /** Daftar PC pada zona kategori beserta status: tersedia | digunakan | offline. */
    public static function daftarPc(KategoriLayanan $kategori, Carbon $mulai, Carbon $selesai, ?int $kecualiBookingId = null): Collection
    {
        return Pc::where('zona', self::zona($kategori))->orderBy('kode_pc')->get()->map(function (Pc $pc) use ($mulai, $selesai, $kecualiBookingId) {
            if ($pc->status !== 'tersedia') {
                $status = 'offline';
            } elseif (self::pcBentrok($pc->id, $mulai, $selesai, $kecualiBookingId)) {
                $status = 'digunakan';
            } else {
                $status = 'tersedia';
            }
            return ['id' => $pc->id, 'kode' => $pc->kode_pc, 'zona' => $pc->zona, 'status' => $status];
        })->values();
    }

    /** Mengecek aturan pembatalan yang berlaku saat ini; null jika jadwal sudah lewat / tidak ada aturan. */
    public static function aturanPembatalan(Booking $booking): ?array
    {
        $jam = now()->diffInMinutes($booking->mulai_at, false) / 60;
        if ($jam <= 0) {
            return null;
        }
        $aturan = AturanPembatalan::where('min_jam_sebelum', '<=', $jam)->orderByDesc('min_jam_sebelum')->first();
        if (!$aturan) {
            return null;
        }
        $persen = (float) $aturan->persen_potongan;
        $potongan = (int) round($booking->total_bayar * $persen / 100);
        return [
            'aturan' => $aturan,
            'jam_tersisa' => round($jam, 1),
            'persen' => $persen,
            'potongan' => $potongan,
            'estimasi_refund' => $booking->total_bayar - $potongan,
        ];
    }
}