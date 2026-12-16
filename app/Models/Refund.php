<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Refund extends Model
{
    protected $table = 'refund';
    protected $guarded = [];
    protected $casts = ['dikembalikan_at' => 'datetime'];

    public function pengajuan(): BelongsTo { return $this->belongsTo(PengajuanPembatalan::class, 'pengajuan_id'); }
}