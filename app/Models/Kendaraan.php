<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kendaraan extends Model
{
    // Nama tabel ditulis manual karena Laravel otomatis memakai bentuk jamak bahasa Inggris
    protected $table = 'kendaraan';

    protected $fillable = [
        'nama', 'jenis', 'merk', 'plat_nomor', 'kapasitas',
        'harga_harian', 'harga_weekend', 'foto', 'status',
    ];

    public function transaksi(): HasMany
    {
        return $this->hasMany(Transaksi::class);
    }
}
