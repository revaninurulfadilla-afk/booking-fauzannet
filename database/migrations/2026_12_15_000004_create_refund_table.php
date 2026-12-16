<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('refund', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengajuan_id')->unique()->constrained('pengajuan_pembatalan');
            $table->unsignedInteger('jumlah_dibayar');
            $table->unsignedInteger('potongan')->default(0);
            $table->unsignedInteger('jumlah_refund');
            $table->string('status', 20)->default('diproses'); // diproses | selesai
            $table->dateTime('dikembalikan_at')->nullable();
            $table->string('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refund');
    }
};
