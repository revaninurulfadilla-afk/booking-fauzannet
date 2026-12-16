<?php

namespace Database\Seeders;

use App\Models\AturanPembatalan;
use App\Models\KategoriLayanan;
use App\Models\Pc;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(UserSeeder::class); // akun admin & owner

        $eksklusif = 'Kecepatan internet 300Mbps 1:1. Seluruh pelanggan reguler tidak diperkenankan bermain saat jam reservasi ini (Privat).';
        foreach ([
            ['kemenkes', 'Pemilihan Internship Kemenkes', 'Prioritas', $eksklusif, 200000],
            ['imigrasi', 'Keimigrasian', 'Prioritas', $eksklusif, 150000],
            ['warticket', 'War Ticket', 'Prioritas', $eksklusif, 75000],
            ['tamu', 'Beli Paket (Tamu)', 'Reguler', 'Voucher otomatis setelah pembayaran sukses, login mandiri di PC booking.', 6000],
        ] as [$slug, $nama, $tipe, $desk, $tarif]) {
            KategoriLayanan::updateOrCreate(['slug' => $slug], [
                'nama' => $nama, 'tipe' => $tipe, 'deskripsi' => $desk, 'tarif_per_jam' => $tarif, 'aktif' => true,
            ]);
        }

        foreach ([
            ['PC-01', 'VIP 300Mbps', 'tersedia'], ['PC-02', 'VIP 300Mbps', 'tersedia'],
            ['PC-03', 'VIP 300Mbps', 'tersedia'], ['PC-04', 'VIP 300Mbps', 'tersedia'],
            ['PC-05', 'Reguler Arena', 'offline'], ['PC-06', 'Reguler Arena', 'tersedia'],
            ['PC-07', 'Reguler Arena', 'tersedia'], ['PC-08', 'Reguler Arena', 'tersedia'],
        ] as [$kode, $zona, $status]) {
            Pc::updateOrCreate(['kode_pc' => $kode], ['zona' => $zona, 'status' => $status]);
        }

        // Aturan pembatalan CONTOH — sesuaikan dengan ketentuan Fauzan Net
        AturanPembatalan::query()->delete();
        AturanPembatalan::insert([
            ['min_jam_sebelum' => 24, 'persen_potongan' => 10, 'boleh_refund' => true, 'boleh_pindah_jadwal' => true,
             'keterangan' => 'Batal minimal 24 jam sebelum jadwal: potongan 10%', 'created_at' => now(), 'updated_at' => now()],
            ['min_jam_sebelum' => 6, 'persen_potongan' => 50, 'boleh_refund' => true, 'boleh_pindah_jadwal' => true,
             'keterangan' => 'Batal 6-24 jam sebelum jadwal: potongan 50%', 'created_at' => now(), 'updated_at' => now()],
            ['min_jam_sebelum' => 0, 'persen_potongan' => 100, 'boleh_refund' => false, 'boleh_pindah_jadwal' => true,
             'keterangan' => 'Batal kurang dari 6 jam sebelum jadwal: tidak ada refund, hanya pindah jadwal', 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}