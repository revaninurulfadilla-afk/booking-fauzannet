<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengajuan_pembatalan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking');
            $table->string('alasan', 255);
            $table->string('jenis', 20); // refund | pindah_jadwal
            // khusus refund
            $table->string('nama_bank', 50)->nullable();
            $table->string('no_rekening', 30)->nullable();
            $table->string('atas_nama', 100)->nullable();
            // khusus pindah jadwal
            $table->dateTime('mulai_baru_at')->nullable();
            $table->dateTime('selesai_baru_at')->nullable();
            $table->foreignId('pc_baru_id')->nullable()->constrained('pc');
            // aturan yang berlaku saat diajukan
            $table->decimal('persen_potongan', 5, 2)->default(0);
            // proses admin
            $table->string('status', 20)->default('menunggu')->index(); // menunggu | disetujui | ditolak
            $table->string('alasan_penolakan', 255)->nullable();
            $table->unsignedBigInteger('admin_id')->nullable(); // diisi nanti saat ada login admin
            $table->dateTime('diproses_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_pembatalan');
    }
};