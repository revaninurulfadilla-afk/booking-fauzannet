<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Booking extends Model
{
    protected $table = 'booking';
    protected $guarded = [];
    protected $casts = ['mulai_at' => 'datetime', 'selesai_at' => 'datetime'];

    public const STATUS_LABEL = [
        'menunggu_pembayaran' => 'Menunggu Pembayaran',
        'aktif' => 'Terkonfirmasi',
        'diajukan_batal' => 'Pengajuan Sedang Diproses',
        'dibatalkan' => 'Dibatalkan',
        'pindah_jadwal' => 'Jadwal Dipindahkan',
        'selesai' => 'Selesai',
        'kedaluwarsa' => 'Pembayaran Gagal / Kedaluwarsa',
    ];

    public const STATUS_BADGE = [
        'menunggu_pembayaran' => 'bg-warning-container text-on-warning-container',
        'aktif' => 'bg-success-container text-on-success-container',
        'diajukan_batal' => 'bg-warning-container text-on-warning-container',
        'dibatalkan' => 'bg-light-error-container text-light-on-error-container',
        'pindah_jadwal' => 'bg-info-container text-on-info-container',
        'selesai' => 'bg-light-surface-container text-light-on-surface-variant',
        'kedaluwarsa' => 'bg-light-error-container text-light-on-error-container',
    ];

    public function pelanggan(): BelongsTo { return $this->belongsTo(Pelanggan::class); }
    public function kategori(): BelongsTo { return $this->belongsTo(KategoriLayanan::class, 'kategori_layanan_id'); }
    public function pc(): BelongsTo { return $this->belongsTo(Pc::class); }
    public function pembayaran(): HasMany { return $this->hasMany(Pembayaran::class); }
    public function vouchers(): HasMany { return $this->hasMany(Voucher::class); }
    public function pengajuan(): HasMany { return $this->hasMany(PengajuanPembatalan::class); }

    public function voucherAktif(): ?Voucher
    {
        return $this->vouchers()->where('status', 'aktif')->latest('id')->first();
    }

    public function pengajuanTerakhir(): ?PengajuanPembatalan
    {
        return $this->pengajuan()->latest('id')->first();
    }

    public function getStatusLabelAttribute(): string
    {
        return self::STATUS_LABEL[$this->status] ?? $this->status;
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGE[$this->status] ?? 'bg-light-surface-container text-light-on-surface-variant';
    }

    public function getTotalLabelAttribute(): string
    {
        return 'Rp ' . number_format($this->total_bayar, 0, ',', '.');
    }

    /** Booking yang sudah dibayar dan jadwalnya belum mulai dapat dibatalkan / dipindah. */
    public function bisaDibatalkan(): bool
    {
        return $this->status === 'aktif' && $this->mulai_at->isFuture();
    }

    /** Masih dalam batas waktu bayar Midtrans. */
    public function bisaLanjutBayar(): bool
    {
        return $this->status === 'menunggu_pembayaran'
            && $this->created_at->gt(now()->subMinutes((int) config('midtrans.menit_kedaluwarsa', 15)));
    }
}