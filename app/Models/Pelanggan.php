<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pelanggan extends Model
{
    protected $table = 'pelanggan';
    protected $guarded = [];
    protected $hidden = ['password'];

    public function isMember(): bool
    {
        return !empty($this->id_member);
    }

    public function getSaldoLabelAttribute(): string
    {
        return 'Rp ' . number_format((int) $this->saldo, 0, ',', '.');
    }
}