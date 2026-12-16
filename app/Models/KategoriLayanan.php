<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriLayanan extends Model
{
    protected $table = 'kategori_layanan';
    protected $guarded = [];
    protected $casts = ['aktif' => 'boolean'];

    public function isPrioritas(): bool { return $this->tipe === 'Prioritas'; }

    public function getTarifLabelAttribute(): string
    {
        return 'Rp ' . number_format($this->tarif_per_jam, 0, ',', '.') . '/jam';
    }
}
