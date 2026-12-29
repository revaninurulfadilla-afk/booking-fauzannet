<?php

namespace Database\Seeders;

use App\Models\KategoriLayanan;
use App\Models\Pelanggan;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/** Data contoh member + kategori "Booking Member". Jalankan: artisan db:seed --class=MemberSeeder */
class MemberSeeder extends Seeder
{
    public function run(): void
    {
        KategoriLayanan::updateOrCreate(['slug' => 'booking-member'], [
            'nama' => 'Booking Member',
            'tipe' => 'Member',
            'deskripsi' => 'Amankan 1 PC untuk self-check-in. Durasi main mengikuti saldo aktual saat login.',
            'tarif_per_jam' => 6000,
            'aktif' => true,
        ]);

        // Member contoh (ganti / hapus sebelum dipakai sungguhan)
        Pelanggan::updateOrCreate(['id_member' => 'MBR-0001'], [
            'nama' => 'Rani Member', 'no_hp' => '081200000001', 'email' => 'rani@contoh.id',
            'password' => Hash::make('member123'), 'saldo' => 50000,
        ]);
        Pelanggan::updateOrCreate(['id_member' => 'MBR-0002'], [
            'nama' => 'Dimas Member', 'no_hp' => '081200000002', 'email' => 'dimas@contoh.id',
            'password' => Hash::make('member123'), 'saldo' => 3000, // saldo kurang dari Rp6.000 (contoh saldo tidak cukup)
        ]);
    }
}