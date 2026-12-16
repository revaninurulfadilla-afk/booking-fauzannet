<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('booking_id')->constrained('booking')->cascadeOnDelete();
            $table->string('metode', 50);
            $table->unsignedInteger('jumlah');
            $table->string('status', 20)->default('menunggu'); // menunggu | berhasil | gagal | kedaluwarsa
            $table->string('referensi', 100)->nullable();
            $table->dateTime('dibayar_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
