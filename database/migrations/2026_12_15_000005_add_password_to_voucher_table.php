<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        // Dilewati kalau kolom sudah ada (aman dijalankan ulang)
        if (Schema::hasColumn('voucher', 'password')) {
            return;
        }
        Schema::table('voucher', function (Blueprint $table) {
            $table->string('password', 10)->nullable()->after('kode'); // password login di PC
        });
    }

    public function down(): void
    {
        if (Schema::hasColumn('voucher', 'password')) {
            Schema::table('voucher', function (Blueprint $table) {
                $table->dropColumn('password');
            });
        }
    }
};