<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();                         // contoh: TRV-0001
            // restrictOnDelete: pelanggan/kendaraan yang punya riwayat transaksi tidak bisa dihapus
            $table->foreignId('pelanggan_id')->constrained('pelanggan')->restrictOnDelete();
            $table->foreignId('kendaraan_id')->constrained('kendaraan')->restrictOnDelete();
            $table->dateTime('waktu_mulai');
            $table->dateTime('waktu_selesai');                        // batas waktu pengembalian
            $table->unsignedInteger('jumlah_hari');
            $table->unsignedInteger('subtotal')->default(0);          // total harga sebelum diskon
            $table->unsignedInteger('diskon')->default(0);            // potongan diskon member (Rupiah)
            $table->unsignedInteger('total')->default(0);             // subtotal - diskon
            $table->enum('status', ['menunggu', 'disewa', 'selesai', 'batal'])->default('menunggu');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi');
    }
};
