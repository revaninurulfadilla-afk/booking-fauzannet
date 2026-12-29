<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('pelanggan', function (Blueprint $table) {
            $table->string('id_member', 20)->nullable()->unique();   // contoh: MBR-0001 (kosong = pelanggan tamu)
            $table->string('password')->nullable();                   // kata sandi member (tersandi)
            $table->unsignedInteger('saldo')->default(0);             // saldo member (Rp)
        });

        Schema::table('pengajuan_pembatalan', function (Blueprint $table) {
            $table->string('tujuan_refund', 10)->default('rekening'); // rekening | saldo
        });
    }

    public function down(): void
    {
        Schema::table('pengajuan_pembatalan', fn (Blueprint $t) => $t->dropColumn('tujuan_refund'));
        Schema::table('pelanggan', function (Blueprint $t) {
            $t->dropUnique(['id_member']);
            $t->dropColumn(['id_member', 'password', 'saldo']);
        });
    }
};