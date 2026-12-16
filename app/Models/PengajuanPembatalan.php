<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PengajuanPembatalan extends Model
{
    protected $table = 'pengajuan_pembatalan';
    protected $guarded = [];
    protected $casts = [
        'mulai_baru_at' => 'datetime',
        'selesai_baru_at' => 'datetime',
        'diproses_at' => 'datetime',
        'persen_potongan' => 'float',
    ];

    public const STATUS_BADGE = [
        'menunggu' => 'bg-warning-container text-on-warning-container',
        'disetujui' => 'bg-success-container text-on-success-container',
        'ditolak' => 'bg-light-error-container text-light-on-error-container',
    ];

    public function booking(): BelongsTo { return $this->belongsTo(Booking::class); }
    public function pcBaru(): BelongsTo { return $this->belongsTo(Pc::class, 'pc_baru_id'); }
    public function admin(): BelongsTo { return $this->belongsTo(User::class, 'admin_id'); }
    public function refund(): HasOne { return $this->hasOne(Refund::class, 'pengajuan_id'); }

    public function getJenisLabelAttribute(): string
    {
        return $this->jenis === 'refund' ? 'Refund' : 'Pindah Jadwal';
    }

    public function getStatusBadgeAttribute(): string
    {
        return self::STATUS_BADGE[$this->status] ?? '';
    }
}