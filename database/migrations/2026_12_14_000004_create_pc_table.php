<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pc', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pc', 20)->unique();   // PC-01
            $table->string('zona', 50);                // VIP 300Mbps | Reguler Arena
            $table->string('status', 20)->default('tersedia'); // tersedia | offline
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pc');
    }
};
