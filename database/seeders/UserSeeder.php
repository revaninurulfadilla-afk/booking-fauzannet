<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun contoh. GANTI password sebelum dipakai sungguhan.
        User::updateOrCreate(['username' => 'admin'], [
            'name' => 'Admin Fauzan Net', 'email' => 'admin@fauzannet.test',
            'password' => 'admin123', 'role' => 'admin', 'aktif' => true,
        ]);
        User::updateOrCreate(['username' => 'owner'], [
            'name' => 'Owner Fauzan Net', 'email' => 'owner@fauzannet.test',
            'password' => 'owner123', 'role' => 'owner', 'aktif' => true,
        ]);
    }
}