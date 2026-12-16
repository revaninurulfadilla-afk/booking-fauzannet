<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('kategori_layanan', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 50)->unique();
            $table->string('nama', 100);
            $table->string('tipe', 20); // Prioritas | Reguler
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('tarif_per_jam');
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kategori_layanan');
    }
};
