<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('aturan_pembatalan', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('min_jam_sebelum');           // batas minimal jam sebelum jadwal mulai
            $table->decimal('persen_potongan', 5, 2)->default(0);
            $table->boolean('boleh_refund')->default(true);
            $table->boolean('boleh_pindah_jadwal')->default(true);
            $table->string('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('aturan_pembatalan');
    }
};
