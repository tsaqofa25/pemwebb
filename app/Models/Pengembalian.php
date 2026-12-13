<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengembalian extends Model
{
    protected $table = 'pengembalian';

    protected $fillable = [
        'transaksi_id', 'waktu_kembali', 'jam_terlambat', 'denda', 'catatan_kondisi',
    ];

    protected function casts(): array
    {
        return ['waktu_kembali' => 'datetime'];
    }

    public function transaksi(): BelongsTo
    {
        return $this->belongsTo(Transaksi::class);
    }
}
