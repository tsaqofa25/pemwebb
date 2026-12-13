<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('kendaraan', function (Blueprint $table) {
            $table->id();
            $table->string('nama');                                   // contoh: Toyota Avanza
            $table->enum('jenis', ['mobil', 'motor']);
            $table->string('merk');
            $table->string('plat_nomor')->unique();
            $table->unsignedTinyInteger('kapasitas');                 // jumlah penumpang
            $table->unsignedInteger('harga_harian');                  // tarif Senin-Jumat (Rupiah)
            $table->unsignedInteger('harga_weekend');                 // tarif Sabtu, Minggu & hari libur
            $table->string('foto')->nullable();
            $table->enum('status', ['tersedia', 'disewa', 'servis'])->default('tersedia');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('kendaraan');
    }
};
