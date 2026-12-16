<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('booking', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking', 30)->unique();
            $table->foreignId('pelanggan_id')->constrained('pelanggan');
            $table->foreignId('kategori_layanan_id')->constrained('kategori_layanan');
            $table->foreignId('pc_id')->constrained('pc');
            $table->dateTime('mulai_at');
            $table->dateTime('selesai_at');
            $table->unsignedTinyInteger('durasi_jam');
            $table->unsignedInteger('total_bayar');
            // menunggu_pembayaran | aktif | diajukan_batal | dibatalkan | pindah_jadwal | selesai
            $table->string('status', 30)->default('menunggu_pembayaran')->index();
            $table->timestamps();
            $table->index(['pc_id', 'mulai_at', 'selesai_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('booking');
    }
};
